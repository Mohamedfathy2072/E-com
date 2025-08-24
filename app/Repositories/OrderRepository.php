<?php

namespace App\Repositories;

use App\Enums\DiscountType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Requests\BuyNowStoreRequest;
use App\Http\Requests\OrderRequest;
use App\Models\GeneralSetting;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Services\NotificationServices;
use Illuminate\Support\Facades\Auth;
use Abedin\Maker\Repositories\Repository;

class OrderRepository extends Repository
{
    /**
     * base method
     *
     * @method model()
     */
    public static function model()
    {
        return Order::class;
    }

    /**
     * Store new order from cart
     */
    public static function storeByrequestFromCart(OrderRequest $request, $paymentMethod, $carts): Payment
    {
        $totalPayableAmount = 0;

        $payment = Payment::create([
            'amount' => $totalPayableAmount,
            'payment_method' => $request->payment_method,
        ]);

        $getCartAmounts = self::getCartWiseAmounts($carts, $request);
        $order = self::createNewOrder($request, $paymentMethod, $getCartAmounts);

        $totalPayableAmount += $getCartAmounts['payableAmount'];
        $payment->orders()->attach($order->id);

        if ($paymentMethod->value == PaymentMethod::REWARD->value) {
            $paymentWithRewardInfo = $request->payment_with_reward_info;

            $order->paymentWithReward()->create([
                'client_id' => $paymentWithRewardInfo['client_id'],
                'bank_name' => $paymentWithRewardInfo['bank_name'],
                'card_holder_name' => $paymentWithRewardInfo['card_holder_name'],
                'card_holder_phone' => $paymentWithRewardInfo['card_holder_phone'],
            ]);
        }

        foreach ($carts as $cart) {
            $cart->product->decrement('quantity', $cart->quantity);

            $product = $cart->product;
            $price = $product->discount_price > 0 ? $product->discount_price : $product->price;

            $color = $product->colors()->where('id', $cart->color_id)->first();
            $size = $product->sizes()->where('id', $cart->size_id)->first();

            if ($size) {
                $sizePrice = $size->pivot->price ?? 0;
                $price = $price + $sizePrice;
            }

            $order->products()->attach($cart->product->id, [
                'quantity' => $cart->quantity,
                'color' => $color?->name,
                'size' => $size?->name,
                'unit' => $cart->unit,
                'is_gift' => $cart->gift_id ? true : false,
                'price' => $price,
            ]);
        }

        $payment->update([
            'amount' => $totalPayableAmount,
        ]);

        $isBuyNow = $request->is_buy_now ?? false;

        auth()->user()->customer->carts()->where('is_buy_now', $isBuyNow)->delete();

        return $payment;
    }

    private static function createNewOrder($request, $paymentMethod, $getCartAmounts)
    {
        $lastOrderId = self::query()->max('id');

        $order = self::create([
            'order_code' => str_pad($lastOrderId + 1, 6, '0', STR_PAD_LEFT),
            'prefix' => 'RC',
            'customer_id' => auth()->user()->customer->id,
            'coupon_id' => $getCartAmounts['coupon'],
            'delivery_charge' => $getCartAmounts['deliveryCharge'],
            'payable_amount' => $getCartAmounts['payableAmount'],
            'total_amount' => $getCartAmounts['totalAmount'],
            'coupon_discount' => $getCartAmounts['discount'],
            'payment_method' => $paymentMethod->value,
            'order_status' => OrderStatus::PENDING->value,
            'address_id' => $request->address_id,
            'instruction' => $request->note,
            'payment_status' => PaymentStatus::PENDING->value,
        ]);

        return $order;
    }

    /**
     * buy now from request
     *
     * @param  mixed  $request
     * @param  mixed  $product
     */
    public static function buyNowFromRequest(BuyNowStoreRequest $request, Product $product, $paymentMethod)
    {
        $quantity = $request->quantity ?? 1;

        $price = $product->discount_price > 0 ? $product->discount_price : $product->price;
        $color = $size = null;
        $extraPrice = 0;

        if ($request->color_id) {
            $color = $product->colors()->where('id', $request->color_id)->first();
        }

        if ($request->size_id) {
            $size = $product->sizes()->where('id', $request->size_id)->first();
            $extraPrice += $size?->pivot->price ?? 0;
        }

        $price += $extraPrice;
        $totalAmount = $price * $quantity;

        $couponDiscount = self::getCouponDiscount($totalAmount, $request->coupon_code);

        $deliveryChargeObject = DeliveryChargeRepository::query()->where('city_id', $request->address->city_id)->first();
        $deliveryCharge = $deliveryChargeObject?->charge ?? 0;

        $totalPayableAmount = ($totalAmount - $couponDiscount['total_discount_amount']) + $deliveryCharge;

        $lastOrderId = self::query()->max('id');

        $order = self::create([
            'order_code' => str_pad($lastOrderId + 1, 6, '0', STR_PAD_LEFT),
            'prefix' =>'RC',
            'customer_id' => auth()->user()->customer->id,
            'coupon_id' => $couponDiscount['coupon']?->id ?? null,
            'delivery_charge' => $deliveryCharge,
            'payable_amount' => $totalPayableAmount,
            'total_amount' => $totalAmount,
            'coupon_discount' => $couponDiscount['total_discount_amount'],
            'payment_method' => $paymentMethod->value,
            'order_status' => OrderStatus::PENDING->value,
            'address_id' => $request->address_id,
            'instruction' => $request->note,
            'payment_status' => PaymentStatus::PENDING->value,
        ]);

        $product->decrement('quantity', $quantity);
        $unit = $request->unit ?? $product->unit?->name;

        $order->products()->attach($product->id, [
            'quantity' => $quantity,
            'color' => $color?->name,
            'size' => $size?->name,
            'unit' => $unit,
            'price' => $price,
        ]);

        if ($paymentMethod->value == PaymentMethod::REWARD->value) {
            $paymentWithRewardInfo = $request->payment_with_reward_info;

            $order->paymentWithReward()->create([
                'client_id' => $paymentWithRewardInfo['client_id'],
                'bank_name' => $paymentWithRewardInfo['bank_name'],
                'card_holder_name' => $paymentWithRewardInfo['card_holder_name'],
                'card_holder_phone' => $paymentWithRewardInfo['card_holder_phone'],
            ]);
        }

        $payment = null;
        if ($paymentMethod->value != PaymentMethod::CASH->value && $paymentMethod->value != PaymentMethod::REWARD->value) {
            $payment = Payment::create([
                'amount' => $totalPayableAmount,
                'payment_method' => $request->payment_method,
            ]);
            $payment->orders()->attach($order->id);
        }

        auth()->user()->customer->carts()->delete();

        return $payment;
    }

    private static function getCartWiseAmounts($products, $request): array
    {
        $totalAmount = 0;
        $discount = 0;
        $giftCharge = 0;
        $coupon = null;

        $deliveryChargeObject = DeliveryChargeRepository::query()->where('city_id', $request->address->city_id)->first();
        $deliveryCharge = $deliveryChargeObject?->charge ?? 0;

        if (is_countable($products)) {

            foreach ($products as $cart) {
                $price = $cart->product->discount_price > 0 ? $cart->product->discount_price : $cart->product->price;
                $sizePrice = $cart->product->sizes()?->where('id', $cart->size_id)->first()->pivot?->price ?? 0;
                $price = $price + $sizePrice;

                $totalAmount += ($price * $cart->quantity);

                if ($cart->gift) {
                    $giftCharge += $cart->gift->price;
                }
            }
        } else {
            $price = $products->product->discount_price > 0 ? $products->product->discount_price : $products->product->price;
            $sizePrice = $products->product->sizes()?->where('id', $products->size_id)->first()->pivot?->price ?? 0;
            $price = $price + $sizePrice;
            $totalAmount = $price * $products->quantity;
            if ($products->gift) {
                $giftCharge += $products->gift->price;
            }
        }

        $totalAmount += $giftCharge;

        // get coupon discount
        $couponDiscount = self::getCouponDiscount($totalAmount, $request->coupon_code);

        // check coupon discount amount
        if ($couponDiscount['total_discount_amount'] > 0) {
            $discount += $couponDiscount['total_discount_amount'];
            $coupon = $couponDiscount['coupon'];
        }

        // calculate payable amount
        $payableAmount = ($totalAmount + $deliveryCharge) - $discount;

        // return array
        return [
            'totalAmount' => $totalAmount,
            'payableAmount' => $payableAmount,
            'discount' => $discount,
            'deliveryCharge' => $deliveryCharge,
            'coupon' => $coupon?->id,
            'giftCharge' => $giftCharge,
        ];
    }

    /**
     * Creates a new order based on the provided order, generates a new order code,
     * and associates it with the corresponding orders and products.
     *
     * @param  Order  $order  The original order to be used as a base for the new order
     * @return Order The newly created order
     */
    public static function reOrder(Order $order): Order
    {
        $lastOrderId = self::query()->max('id');

        $newOrder = self::create([
            'order_code' => str_pad($lastOrderId + 1, 6, '0', STR_PAD_LEFT),
            'prefix' => 'RC',
            'customer_id' => $order->customer_id,
            'coupon_id' => $order->coupon_id ?? null,
            'delivery_charge' => $order->delivery_charge,
            'payable_amount' => $order->payable_amount,
            'total_amount' => $order->total_amount,
            'discount' => $order->discount,
            'payment_method' => $order->payment_method,
            'order_status' => OrderStatus::PENDING->value,
            'address_id' => $order->address_id,
            'instruction' => $order->instruction,
            'payment_status' => PaymentStatus::PENDING->value,
        ]);

        foreach ($order->products as $product) {

            $qty = $product->pivot->quantity;

            $product->decrement('quantity', $qty);

            $newOrder->products()->attach($product->id, [
                'quantity' => $product->pivot->quantity,
                'color' => $product->pivot->color ?? null,
                'size' => $product->pivot->size ?? null,
                'unit' => $product->pivot->unit ?? null,
            ]);
        }

        return $order;
    }

    /**
     * Get applied coupon orders
     *
     * @param  mixed  $coupon
     * @return collection
     */
    public static function getAppliedCouponOrders($coupon)
    {
        return auth()->user()->customer?->orders()?->where('coupon_id', $coupon->id)->get();
    }

    /**
     * Get coupon discount
     *
     * @param  mixed  $totalAmount
     * @param  mixed  $couponCode
     * @return array
     */
    public static function getCouponDiscount($totalAmount, $couponCode = null)
    {
        $totalOrderAmount = 0;
        $totalDiscountAmount = 0;
        $coupon = null;

        if ($couponCode) {
            $coupon = CouponRepository::query()->where('code', $couponCode)->Active()->isValid()->first();

            if ($coupon) {
                $discount = self::getCouponDiscountAmount($coupon, $totalAmount);

                $totalOrderAmount += $discount['total_amount'];
                $totalDiscountAmount += $discount['discount_amount'];
            }
        } else {

            $collectedCoupons = CouponRepository::getCollectedCoupons();

            foreach ($collectedCoupons as $collectedCoupon) {

                $discount = self::getCouponDiscountAmount($collectedCoupon, $totalAmount);

                $totalOrderAmount += $discount['total_amount'];

                if ($discount['discount_amount'] > 0) {
                    $coupon = $collectedCoupon;
                    $totalDiscountAmount += $discount['discount_amount'];
                    break;
                }
            }
        }

        return [
            'total_order_amount' => $totalOrderAmount,
            'total_discount_amount' => $totalDiscountAmount,
            'coupon' => $coupon,
        ];
    }

    /**
     * Get coupon discount amount
     *
     * @param  mixed  $coupon
     * @param  mixed  $totalAmount
     * @return array
     */
    private static function getCouponDiscountAmount($coupon, $totalAmount)
    {
        $appliedOrders = self::getAppliedCouponOrders($coupon);

        $amount = $coupon->type->value == DiscountType::PERCENTAGE->value ? ($totalAmount * $coupon->discount) / 100 : $coupon->discount;

        $couponDiscount = 0;
        if ($appliedOrders->count() < ($coupon->limit_for_user ?? 500) && $coupon->min_amount <= $totalAmount) {
            $couponDiscount = $amount;
            if ($coupon->max_discount_amount && $coupon->max_discount_amount < $amount) {
                $couponDiscount = $coupon->max_discount_amount;
            }
        }

        return [
            'total_amount' => $totalAmount,
            'discount_amount' => (float) round($couponDiscount ?? 0, 2),
        ];
    }

    /**
     * Order status update from rider
     */
    public static function OrderStatusUpdateFromRider(Order $order, $driverOrder, $orderStatus)
    {
        if ($orderStatus == OrderStatus::PROCESSING->value) {
            $driverOrder->update(['is_accept' => true]);
        }

        $order->update([
            'order_status' => ($orderStatus == 'deliveredAndPaid') ? OrderStatus::DELIVERED->value : $orderStatus,
        ]);

        if ($orderStatus == OrderStatus::PICKUP->value) {
            $order->update([
                'pick_date' => now(),
                'order_status' => OrderStatus::ON_THE_WAY->value,
            ]);
        }

        $paymentMethod = $order->payment_method->value;

        $isDelivery = false;
        if ($paymentMethod != PaymentMethod::CASH->value && $orderStatus == OrderStatus::DELIVERED->value) {
            $isDelivery = true;
        }

        if (($orderStatus == 'deliveredAndPaid') || $isDelivery) {

            $driverOrder->update(['is_completed' => true]);

            if ($paymentMethod == PaymentMethod::CASH->value) {
                $driverOrder->update(['cash_collect' => true]);

                $totalCashCollected = $driverOrder->driver->total_cash_collected + $order->payable_amount;

                $driverOrder->driver->update([
                    'total_cash_collected' => $totalCashCollected,
                ]);
            }

            $generalSetting = GeneralSetting::first();

            $commission = 0;

            if ($generalSetting?->commission_charge != 'monthly') {

                if ($generalSetting?->commission_type != 'fixed') {
                    $commission = $order->total_amount * $generalSetting->commission / 100;
                } else {
                    $commission = $generalSetting->commission ?? 0;
                }
            }

            $order->update([
                'delivery_date' => now(),
                'delivered_at' => now(),
                'payment_status' => PaymentStatus::PAID->value,
                'admin_commission' => $commission,
            ]);

            $wallet = Auth::user()?->wallet;

            WalletRepository::updateByRequest($wallet, $order->total_amount, 'credit');

            TransactionRepository::storeByRequest($wallet, $commission, 'debit', true, true, 'admin commission added', 'order commision added in admin wallet');

            $driverWallet = DriverRepository::getWallet($driverOrder->driver);

            $deliveryCharge = $order->delivery_charge;

            WalletRepository::updateByRequest($driverWallet, $deliveryCharge, 'credit');
        }

        $message = "Hello {$order->customer->user->name}. Your order status is {$orderStatus}. OrderID: {$order->prefix}{$order->order_code}";

        $title = 'Order Status Update';

        if ($order->customer->user->devices->count() > 0) {

            $deviceKeys = $order->customer->user->devices->pluck('key')->toArray();
            try {
                NotificationServices::sendNotification($message, $deviceKeys, $title);
            } catch (\Exception $e) {
            }
        }

        NotificationRepository::storeByRequest((object) [
            'title' => $title,
            'content' => $message,
            'user_id' => $order->customer->user_id,
            'url' => $order->id,
            'type' => 'order',
            'icon' => null,
            'is_read' => false,
        ]);
    }
}
