<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Models\City;
use App\Repositories\CityRepository;
use App\Repositories\CountryRepository;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $cities = CityRepository::query()->when($search, function ($query) use ($search) {
            return $query->where('name', 'like', "%$search%");
        })->orderBy('id')->paginate(20)->withQueryString();

        return view('admin.city.index', compact('cities'));
    }

    public function create()
    {
        $countries = CountryRepository::query()->orderBy('id')->get();

        return view('admin.city.create', compact('countries'));
    }

    public function store(CityRequest $request)
    {
        CityRepository::storeByRequest($request);

        return to_route('admin.city.index')->withSuccess(__('City added successfully'));
    }

    public function edit(City $city)
    {
        $countries = CountryRepository::query()->orderBy('id')->get();

        return view('admin.city.edit', compact('city', 'countries'));
    }

    public function update(CityRequest $request, City $city)
    {
        CityRepository::updateByRequest($request, $city);

        return to_route('admin.city.index')->withSuccess(__('City updated successfully'));
    }

    public function destroy(City $city)
    {
        $city->delete();

        return to_route('admin.city.index')->withSuccess(__('City deleted successfully'));
    }

    public function import()
    {
        return view('admin.city.import');
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:json',
        ]);

        $file = $request->file('file');
        $jsonContent = $file->get();
        $data = json_decode($jsonContent, true);

        if (!$data || !isset($data['country']) || !isset($data['cities']) || !is_array($data['cities'])) {
            return back()->withErrors(['file' => __('Invalid JSON format.')]);
        }

        $country = CountryRepository::query()->where('name', $data['country'])->first();

        if (!$country) {
            return back()->withErrors(['file' => __('Country not found in database.')]);
        }

        // Remove existing cities for this country
        CityRepository::query()->where('country_id', $country->id)->delete();

        // Insert new cities
        $cities = array_map(fn($cityName) => [
            'country_id' => $country->id,
            'name' => $cityName,
            'created_at' => now(),
            'updated_at' => now(),
        ], $data['cities']);

        CityRepository::query()->insert($cities);

        return to_route('admin.city.index')->withSuccess(__('Cities imported successfully.'));
    }

    public function jsonTemplate()
    {
        $data = [
            "country" => "Bangladesh",
            "cities" => [
                "Dhaka",
                "Rajshahi",
                "Sylhet"
            ]
        ];

        $fileName = 'city_template.json';

        $headers = [
            'Content-type' => 'application/json',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $fileName)
        ];

        return response()->json($data, 200, $headers);
    }
}
