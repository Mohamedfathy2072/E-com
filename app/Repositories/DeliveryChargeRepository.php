<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Http\Requests\DeliveryChargeRequest;
use App\Models\DeliveryCharge;

class DeliveryChargeRepository extends Repository
{
    public static function model()
    {
        return DeliveryCharge::class;
    }

    public static function storeByRequest(DeliveryChargeRequest $request): DeliveryCharge
    {
        return self::create([
            'city_id' => $request->city_id,
            'charge' => $request->delivery_charge,
        ]);
    }

    public static function updateByRequest(DeliveryChargeRequest $request, DeliveryCharge $deliveryCharge): DeliveryCharge
    {
        $deliveryCharge->update([
            'city_id' => $request->city_id,
            'charge' => $request->delivery_charge,
        ]);

        return $deliveryCharge;
    }
}
