<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\CityResource;
use App\Http\Resources\CountryResource;
use App\Repositories\CityRepository;
use App\Repositories\CountryRepository;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = CountryRepository::query()->orderBy('id')->get();

        return $this->json('all countries', [
            'countries' => CountryResource::collection($countries),
        ]);
    }

    public function cities(Request $request)
    {
        $countryId = $request->country_id;

        $cities = CityRepository::query()->when($countryId, function ($query) use ($countryId) {
            return $query->where('country_id', $countryId);
        })->orderBy('id')->get();

        return $this->json('cities', [
            'cities' => CityResource::collection($cities),
        ]);
    }
}
