<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\PaymentWithRewardInfoRepository;
use Illuminate\Http\Request;

class PaymentWithRewardController extends Controller
{
    public function index()
    {
        $customer = auth()->user()->customer;
        $info = PaymentWithRewardInfoRepository::query()->where('customer_id', $customer->id)->first();

        return $this->json('info', [
            'client_id' => $info?->client_id,
            'bank_name' => $info?->bank_name,
            'card_holder_name' => $info?->card_holder_name,
            'card_holder_phone' => $info?->card_holder_phone,
        ]);
    }

    public function store(Request $request)
    {
        $customer = auth()->user()->customer;

        $request->validate([
            'client_id' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'card_holder_name' => 'required|string|max:255',
            'card_holder_phone' => 'required|string|max:255',
        ]);

        $info = PaymentWithRewardInfoRepository::query()->where('customer_id', $customer->id)->first();

        if (!$info) {
            $info = PaymentWithRewardInfoRepository::create([
                'customer_id' => $customer->id,
                'client_id' => $request->client_id,
                'bank_name' => $request->bank_name,
                'card_holder_name' => $request->card_holder_name,
                'card_holder_phone' => $request->card_holder_phone,
            ]);
        } else {
            $info->update([
                'client_id' => $request->client_id,
                'bank_name' => $request->bank_name,
                'card_holder_name' => $request->card_holder_name,
                'card_holder_phone' => $request->card_holder_phone,
            ]);
        }

        return $this->json('info', [
            'client_id' => $info->client_id,
            'bank_name' => $info->bank_name,
            'card_holder_name' => $info->card_holder_name,
            'card_holder_phone' => $info->card_holder_phone,
        ]);
    }
}
