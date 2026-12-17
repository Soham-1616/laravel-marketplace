<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->enum('type', ['product', 'service']);
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->text('description');
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();
            $table->foreignId('subcategory_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();
            $table->foreignId('country_id')
                ->constrained('countries')
                ->restrictOnDelete();
            $table->foreignId('state_id')
                ->constrained('states')
                ->restrictOnDelete();
            $table->foreignId('city_id')
                ->constrained('cities')
                ->restrictOnDelete();
            $table->foreignId('area_id')
                ->nullable()
                ->constrained('areas')
                ->nullOnDelete();
            $table->decimal('price', 12, 2)->default(0.00);
            $table->enum('status', ['active', 'sold', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at'], 'listings_status_created_idx');
            $table->index(['status', 'category_id', 'created_at'], 'listings_status_cat_created_idx');
            $table->index(['status', 'subcategory_id', 'created_at'], 'listings_status_subcat_created_idx');
            $table->index(['status', 'city_id', 'created_at'], 'listings_status_city_created_idx');
            $table->index(['status', 'city_id', 'category_id', 'created_at'], 'listings_status_city_cat_created_idx');
            $table->index(['status', 'type', 'created_at'], 'listings_status_type_created_idx');
            $table->index(['user_id', 'created_at'], 'listings_user_created_idx');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE listings ADD CONSTRAINT listings_price_check CHECK (price >= 0)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
