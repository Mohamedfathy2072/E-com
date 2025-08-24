<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Http\Requests\CartRequest;
use App\Http\Requests\GiftRequest;
use App\Http\Resources\AddressResource;
use App\Http\Resources\ColorResource;
use App\Http\Resources\SizeResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Number;

class CartRepository extends Repository
{
    public static function model()
    {
        return Cart::class;
    }

    public static function cartProducts($carts)
    {
        $cartProducts = collect([]);

        foreach ($carts as $cart) {
            $productArray = collect([]);

            $discountPercentage = $cart->product->getDiscountPercentage($cart->product->price, $cart->product->discount_price);
            $totalSold = $cart->product->orders->sum('pivot.quantity');

            $gift = null;

            if ($cart->gift_id) {
                $gift = [
                    'id' => $cart->gift_id,
                    'cart_id' => $cart->id,
                    'name' => $cart->gift->name,
                    'thumbnail' => $cart->gift->thumbnail,
                    'price' => (float) $cart->gift->price,
                    'receiver_name' => $cart->gift_receiver_name,
                    'sender_name' => $cart->gift_sender_name,
                    'note' => $cart->gift_note,
                    'address' => $cart->address ? AddressResource::make($cart->address) : null,
                ];
            }

            $color = $size = null;
            $extraPrice = 0;

            if ($cart->color_id) {
                $color = $cart->product->colors()->where('id', $cart->color_id)->first();
            }

            if ($cart->size_id) {
                $size = $cart->product->sizes()->where('id', $cart->size_id)->first();
                $extraPrice += $size->pivot->price ?? 0;
            }

            $mainPrice = $cart->product->price + $extraPrice;
            $discountPrice = $cart->product->discount_price > 0 ? ($cart->product->discount_price + $extraPrice) : 0;

            if ($discountPrice > 0) {
                $discountPercentage = ($mainPrice - $discountPrice) / $mainPrice * 100;
            }

            $thumbnail = null;

            if ($cart->color_id) {
                $thumbnailObj = $cart->product->allThumbnails()->where('color_id', $cart->color_id)->first();

                if ($thumbnailObj) {
                    $thumbnail = $thumbnailObj->thumbnail;
                }
            }

            if (! $thumbnail) {
                $thumbnail = $cart->product->thumbnail;
            }

            $productArray[] = (object) [
                'id' => $cart->product->id,
                'quantity' => (int) $cart->quantity,
                'name' => $cart->product->name,
                'thumbnail' => $thumbnail,
                'brand' => $cart->product->brand?->name ?? null,
                'price' => (float) number_format($mainPrice, 2, '.', ''),
                'discount_price' => (float) number_format($discountPrice, 2, '.', ''),
                'discount_percentage' => (float) number_format($discountPercentage, 2, '.', ''),
                'rating' => (float) $cart->product->averageRating,
                'total_reviews' => (string) Number::abbreviate($cart->product->reviews->count(), maxPrecision: 2),
                'total_sold' => (string) number_format($totalSold, 0, '.', ','),
                'color' => $color ? ColorResource::make($color) : null,
                'size' => $size ? SizeResource::make($size) : null,
                'unit' => $cart->unit,
                'gift' => $gift,
            ];

            $hasGift = GiftRepository::query()->isActive()->count() > 0 ? true : false;

            $cartProducts[] = (object) [
                'has_gift' => (bool) $hasGift,
                'products' => $productArray,
            ];
        }

        return $cartProducts;
    }

    /**
     * Store or update cart by request.
     */
    public static function storeOrUpdateByRequest(CartRequest $request, Product $product): Cart
    {
        $isBuyNow = $request->is_buy_now ?? false;

        $customer = auth()->user()->customer;

        $cart = $customer->carts()?->where('product_id', $product->id)->where('is_buy_now', $isBuyNow)->first();

        if ($cart) {
            $cart->update([
                'quantity' => $cart->quantity + 1,
                'color_id' => $request->color_id ?? $cart->color_id,
                'size_id' => $request->size_id ?? $cart->size_id,
                'unit' => $request->unit ?? $cart->unit,
            ]);

            return $cart;
        }

        return self::create([
            'customer_id' => $customer->id,
            'product_id' => $request->product_id,
            'color_id' => $request->color_id,
            'size_id' => $request->size_id,
            'is_buy_now' => $isBuyNow,
            'quantity' => $request->quantity ?? 1,
            'unit' => $request->unit ?? $product->unit?->name,
        ]);
    }

    public static function checkoutByRequest($request, $carts)
    {
        $totalAmount = 0;
        $giftCharge = 0;
        $couponDiscount = 0;
        $payableAmount = 0;

        if ($carts->isNotEmpty()) {
            foreach ($carts as $cart) {
                $price = $cart->product->discount_price > 0 ? $cart->product->discount_price : $cart->product->price;
                $extraPrice = 0;

                if ($cart->size_id) {
                    $size = $cart->product->sizes()->where('id', $cart->size_id)->first();
                    $extraPrice += $size->pivot->price ?? 0;
                }

                $price += $extraPrice;
                $totalAmount += $price * $cart->quantity;

                if ($cart->gift) {
                    $giftCharge += $cart->gift->price;
                }
            }

            // generate array for get discount
            $products = collect([]);

            foreach ($carts as $cart) {
                $products->push([
                    'id' => $cart->product_id,
                    'quantity' => (int) $cart->quantity
                ]);
            }

            $array = (object) [
                'coupon_code' => $request->coupon_code,
                'products' => $products,
            ];

            // get coupon discount
            $getDiscount = CouponRepository::getCouponDiscount($array);

            $couponDiscount = $getDiscount['discount_amount'];

            $totalAmount += $giftCharge;
            $payableAmount = $totalAmount - $couponDiscount;
        }

        return [
            'total_amount' => (float) round($totalAmount, 2),
            'coupon_discount' => (float) round($couponDiscount, 2),
            'payable_amount' => (float) round($payableAmount, 2),
            'gift_charge' => (float) round($giftCharge, 2),
        ];
    }

    public static function giftAddToCart(GiftRequest $request, Cart $cart): Cart
    {
        $cart->update([
            'gift_id' => $request->gift_id,
            'gift_receiver_name' => $request->receiver_name,
            'gift_sender_name' => $request->sender_name ?? auth()->user()->name,
            'gift_note' => $request->note,
            'address_id' => $request->address_id,
        ]);

        return $cart;
    }

    public static function giftDeleteToCart($request)
    {
        $cart = self::find($request->cart_id);

        if ($cart) {
            $cart->update([
                'gift_id' => null,
                'gift_receiver_name' => null,
                'gift_sender_name' => null,
                'gift_note' => null,
                'address_id' => null,
            ]);
        }

        return $cart;
    }
}
