<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Http\Requests\CityRequest;
use App\Models\City;

class CityRepository extends Repository
{
    public static function model()
    {
        return City::class;
    }

    public static function storeByRequest(CityRequest $request): City
    {
        return self::create([
            'country_id' => $request->country_id,
            'name' => $request->name,
        ]);
    }

    public static function updateByRequest(CityRequest $request, City $city): City
    {
        $city->update([
            'country_id' => $request->country_id,
            'name' => $request->name,
        ]);

        return $city;
    }

    public static function importCities($rows)
    {
        //
    }
}
