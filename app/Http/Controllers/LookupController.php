<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    public function categories(Request $request): JsonResponse
    {
        $type = $request->query('type');

        $query = Category::query()
            ->parents()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name');

        if (in_array($type, ['product', 'service'], true)) {
            $query->whereIn('type_scope', ['all', $type]);
        }

        return response()->json($query->get(['id', 'name', 'slug', 'type_scope']));
    }

    public function subcategories(Category $category): JsonResponse
    {
        $subcategories = $category->children()
            ->active()
            ->get(['id', 'name', 'slug']);

        return response()->json($subcategories);
    }

    public function states(Country $country): JsonResponse
    {
        $states = $country->states()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($states);
    }

    public function cities(State $state): JsonResponse
    {
        $cities = $state->cities()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json($cities);
    }

    public function areas(City $city): JsonResponse
    {
        $areas = $city->areas()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($areas);
    }
}
