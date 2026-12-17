<?php

namespace Tests\Feature;

use App\Enums\ListingType;
use App\Models\Area;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Listing;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_pages_load_successfully(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('listings.index'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_user_can_register_login_and_logout(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test Seller',
            'email' => 'seller_test_unique@example.com',
            'phone' => '9876543210',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'seller_test_unique@example.com',
            'password' => 'Password123!',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_guest_cannot_access_create_listing_page(): void
    {
        $this->get(route('listings.create'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_listing_with_images(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = Category::where('slug', 'mobiles')->firstOrFail();
        $subcategory = $category->children()->firstOrFail();
        $country = Country::where('code', 'IN')->firstOrFail();
        $state = State::where('country_id', $country->id)->firstOrFail();
        $city = City::where('slug', 'pune')->firstOrFail();
        $area = Area::where('city_id', $city->id)->firstOrFail();

        $file1 = UploadedFile::fake()->image('phone1.jpg', 640, 480);
        $file2 = UploadedFile::fake()->image('phone2.png', 640, 480);

        $response = $this->actingAs($user)->post(route('listings.store'), [
            'type' => ListingType::Product->value,
            'title' => 'Test Smartphone Listing',
            'description' => 'Mint condition smartphone with box and bill.',
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'city_id' => $city->id,
            'area_id' => $area->id,
            'price' => '25000.00',
            'images' => [$file1, $file2],
        ]);

        $listing = Listing::where('title', 'Test Smartphone Listing')->firstOrFail();
        $response->assertRedirect(route('listings.show', $listing));

        $this->assertSame($user->id, $listing->user_id);
        $this->assertCount(2, $listing->images);
        $this->assertTrue($listing->primaryImage !== null);

        foreach ($listing->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
            $this->get(route('media.show', ['path' => $img->image_path]))->assertOk();
        }
    }

    public function test_media_route_blocks_traversal_and_non_listing_paths(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('.gitignore', "*\n");
        Storage::disk('public')->put('other/secret.txt', 'secret');

        $this->get('/media/.env')->assertNotFound();
        $this->get('/media/../../.env')->assertNotFound();
        $this->get('/media/listings/../.gitignore')->assertNotFound();
        $this->get('/media/.gitignore')->assertNotFound();
        $this->get('/media/other/secret.txt')->assertNotFound();
        $this->get('/media/listings/nonexistent.jpg')->assertNotFound();
    }

    public function test_owner_cannot_delete_another_listings_image_via_update(): void
    {
        Storage::fake('public');

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $listingA = $this->createListingForUser($userA, 'User A Listing', 'mobiles', 'pune');
        $listingB = $this->createListingForUser($userB, 'User B Listing', 'mobiles', 'pune');

        $imageA = $listingA->images()->create([
            'image_path' => 'listings/user-a-photo.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        $response = $this->actingAs($userB)->put(route('listings.update', $listingB), [
            'type' => ListingType::Product->value,
            'title' => 'User B Updated Title',
            'description' => 'Updated description for User B listing.',
            'category_id' => $listingB->category_id,
            'subcategory_id' => $listingB->subcategory_id,
            'country_id' => $listingB->country_id,
            'state_id' => $listingB->state_id,
            'city_id' => $listingB->city_id,
            'area_id' => $listingB->area_id,
            'price' => '16000',
            'status' => 'active',
            'remove_images' => [$imageA->id],
        ]);

        $response->assertSessionHasErrors('remove_images.0');
        $this->assertDatabaseHas('listing_images', ['id' => $imageA->id]);
    }

    public function test_listing_validation_rejects_mismatched_subcategory_and_location_hierarchy(): void
    {
        $user = User::factory()->create();
        $mobiles = Category::where('slug', 'mobiles')->firstOrFail();
        $vehicles = Category::where('slug', 'vehicles')->firstOrFail();
        $vehicleSubcategory = $vehicles->children()->firstOrFail();

        $country = Country::where('code', 'IN')->firstOrFail();
        $state = State::where('country_id', $country->id)->firstOrFail();
        $pune = City::where('slug', 'pune')->firstOrFail();
        $mumbai = City::where('slug', 'mumbai')->firstOrFail();
        $mumbaiArea = Area::where('city_id', $mumbai->id)->firstOrFail();

        $response = $this->actingAs($user)->post(route('listings.store'), [
            'type' => 'product',
            'title' => 'Invalid Hierarchy Test',
            'description' => 'Testing category and area hierarchy validation.',
            'category_id' => $mobiles->id,
            'subcategory_id' => $vehicleSubcategory->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'city_id' => $pune->id,
            'area_id' => $mumbaiArea->id,
            'price' => '1000',
        ]);

        $response->assertSessionHasErrors(['subcategory_id', 'area_id']);
    }

    public function test_user_cannot_edit_or_delete_another_users_listing(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $listing = $this->createListingForUser($owner, 'Owner Product', 'mobiles', 'pune');

        $this->actingAs($otherUser)->get(route('listings.edit', $listing))->assertForbidden();
        $this->actingAs($otherUser)->put(route('listings.update', $listing), [
            'type' => ListingType::Product->value,
            'title' => 'Unauthorized Update Attempt',
            'description' => 'Should be rejected by policy authorization.',
            'category_id' => $listing->category_id,
            'subcategory_id' => $listing->subcategory_id,
            'country_id' => $listing->country_id,
            'state_id' => $listing->state_id,
            'city_id' => $listing->city_id,
            'area_id' => $listing->area_id,
            'price' => '15000',
            'status' => 'active',
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('listings.destroy', $listing))->assertForbidden();
    }

    public function test_category_city_and_combined_filtering_and_detail_page(): void
    {
        $user = User::factory()->create(['phone' => '9999988888']);

        $puneListing = $this->createListingForUser($user, 'Pune Laptop Deal', 'electronics', 'pune');
        $mumbaiListing = $this->createListingForUser($user, 'Mumbai Plumbing Service', 'home-services', 'mumbai', ListingType::Service);

        $electronics = Category::where('slug', 'electronics')->firstOrFail();
        $pune = City::where('slug', 'pune')->firstOrFail();

        $this->get(route('listings.category', $electronics))
            ->assertOk()
            ->assertSee('Pune Laptop Deal')
            ->assertDontSee('Mumbai Plumbing Service');

        $this->get(route('listings.city', $pune))
            ->assertOk()
            ->assertSee('Pune Laptop Deal')
            ->assertDontSee('Mumbai Plumbing Service');

        $this->get(route('listings.city.category', [$pune, $electronics]))
            ->assertOk()
            ->assertSee('Pune Laptop Deal')
            ->assertDontSee('Mumbai Plumbing Service');

        $this->get(route('listings.show', $puneListing))
            ->assertOk()
            ->assertSee('Pune Laptop Deal')
            ->assertSee($user->name)
            ->assertSee('9999988888');
    }

    private function createListingForUser(
        User $user,
        string $title,
        string $categorySlug,
        string $citySlug,
        ListingType $type = ListingType::Product
    ): Listing {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $subcategory = $category->children()->firstOrFail();
        $city = City::where('slug', $citySlug)->firstOrFail();
        $state = $city->state;
        $country = $state->country;
        $area = $city->areas()->first();

        return $user->listings()->create([
            'type' => $type->value,
            'title' => $title,
            'slug' => str()->slug($title) . '-' . str()->random(6),
            'description' => 'Detailed description for ' . $title,
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'city_id' => $city->id,
            'area_id' => $area?->id,
            'price' => 15000,
            'status' => 'active',
        ]);
    }
}
