<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
         @font-face {
            font-family: 'Kalpurush';
            src: url('./fonts/kalpurush.ttf') format('truetype');
        }

        @page {
            margin: 0;
            padding: 0;
            size: a4;
        }

        body {
            font-family: sans-serif;
            margin: 0;
            padding: 16px;
            background-color: #F9FAFC;
            font-size: 14px;
            color: #303042;
            line-height: 18px;
            -webkit-print-color-adjust: exact;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            -webkit-text-size-adjust: 100%;
            -moz-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            text-size-adjust: 100%;
            position: relative;
        }

        p,
        h2,
        h1,
        h3,
        h4,
        h5,
        h6 {
            margin: 0;
        }

        .display-table {
            display: table;
        }

        .table-cell {
            display: table-cell;
        }

        .header {
            display: table;
            width: 100%;
            color: #5E6470;
            padding: 12px;
        }

        .header .row {
            display: table-cell;
            width: 50%;
            vertical-align: middle;
        }

        .header .logo {
            width: 65px;
            height: 65px;
        }

        .header img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .text-right {
            text-align: right !important;
        }

        .pl-3 {
            padding-left: 12px;
        }

        .pt-2 {
            padding: 5px;
        }

        .pt-1-5 {
            padding-top: 2px;
        }

        .pt-1 {
            padding-top: 4px;
        }

        .pt-3 {
            padding-top: 12px;
        }

        .site-name {
            font-size: 18px;
            font-weight: 600;
            color: #303042;
            line-height: normal;
        }

        .text-gray {
            color: #5E6470;
        }

        .fz-14 {
            font-size: 14px;
            line-height: 16px
        }

        .contains {
            position: absolute;
            padding: 12px;
            background: #fff;
            left: 16px;
            right: 16px;
            bottom: 16px;
            top: 120px;
            border-radius: 16px;
        }

        .fw-400 {
            font-weight: 400 !important;
        }

        .fw-500 {
            font-weight: 500;
        }

        .fw-bold {
            font-weight: bold;
        }

        .w-full {
            width: 100%;
        }

        .payAmount {
            font-size: 24px;
            font-style: normal;
            font-weight: 400;
        }

        .qrCode {
            width: 61px;
            height: 60px;
        }

        .invoice-details {
            width: 100%;
            margin-top: 20px;
        }

        .invoice-details tr th {
            text-align: left;
            font-weight: normal;
            color: #5E6470;
        }

        .invoice-details tr td {
            font-weight: 500;
        }

        .payment-info {
            width: 100%;
            margin-top: 20px;
            border: 1px solid #CFCFCF;
        }

        .items-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .items-table tr th {
            text-align: left;
            padding: 12px;
            background: #3546AE;
            color: #fff;
            font-style: normal;
            font-weight: 600;
        }

        .items-table tr {
            border-right: 0.5px solid #CFCFCF;
            border-bottom: 0.5px solid #CFCFCF;
            border-left: 0.5px solid #CFCFCF;
        }

        .items-table tr td {
            font-weight: 500;
            padding: 12px;
            background: #FFF;
        }

        .text-center {
            text-align: center !important;
        }

        .product-des {
            font-size: 10px;
            font-weight: 400;
        }

        .invoice-total {
            width: 320px;
            float: right;
            margin-top: 8px;
        }

        .clearfix {
            display: block;
            clear: both;
            content: "";
        }

        .border-top {
            border-top: 1px solid #CFCFCF;
            margin-top: 6px;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
        }

        .footer {
            width: 95%;
            position: absolute;
            display: table;
            left: 20px;
            right: 32px;
            color: #303042;
            padding: 8px;
            bottom: 60px;
        }

        .footer .signature {
            border-top: 1px solid #303042;
            padding: 0 8px;
        }

        .currencyFont {
            font-family: 'Kalpurush', sans-serif;
            font-style: normal;
            font-weight: normal;
            font-size: 16px;
            line-height: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="row ">
            <div class="display-table">
                <div class="logo">
                    <img src="./assets/favicon.png" alt="alicom Logo">
                </div>
                <div class="table-cell pl-3">
                    <h2 class="site-name">{{ config('app.name') }}</h2>
                    <p class="pt-1-5">{{ config('app.url') }}</p>
                    <p class="pt-1-5">{{ $generalSetting?->email }}</p>
                    <p class="pt-1-5">{{ $generalSetting?->mobile }}</p>
                </div>
            </div>
        </div>

        <div class="row text-right">
            <p class="fz-14">Business address</p>
            <p class="fz-14 pt-1-5">{{ $generalSetting?->address }}</p>
        </div>
    </div>

    <div class="contains">

        <div class="display-table w-full">
            <div>
                <div>
                    <span class="text-gray">Bill To: </span>
                    <span class="fw-500 pt-1">{{ $order->customer?->user?->name }}</span>
                </div>
                <div>
                    <span class="text-gray pt-1">Address: </span>
                    <span class="fw-500 pt-1">
                        {{ ($order?->address?->address_line ?? 'N/A') . ($order->address?->address_line2 ? ', ' . $order->address?->address_line2 : '') . ', ' . ($order->address?->city?->name ?? 'N/A') }}
                    </span>
                </div>
                <div>
                    <span class="text-gray pt-1">Email: </span>
                    <span class="fw-500 pt-1">{{ $order->customer?->user?->email }}</span>
                </div>
            </div>
            <div class="table-cell text-right" style="width: 110px;">
                <p>Invoice of (<span class="currencyFont">{{ $generalSetting?->currency }}</span>)</p>
                <h3 class="payAmount currencyFont">{{ showCurrency($order->payable_amount) }}</h3>
                <div class="pt-2">
                    <img class="qrCode" src="{{ $qrCodeImage }}" alt="">
                </div>
            </div>
        </div>

        <table class="invoice-details">
            <tr>
                <th>Payment Method</th>
                <th>Invoice Number</th>
                <th>Invoice Date</th>
                <th style="text-align: right !important">Order Date</th>
            </tr>
            <tr>
                <td>{{ $order->payment_method->value }}</td>
                <td>#{{ $order->prefix . $order->order_code }}</td>
                <td>{{ now()->format('d F, Y') }}</td>
                <td class="text-right">{{ $order->created_at->format('d F, Y') }}</td>
            </tr>
        </table>

        @if ($order->paymentWithReward)
            <div class="payment-info">
                <div style="padding: 12px; background-color: #3546AE; color: #fff">Payment Info</div>
                <div style="padding: 12px">
                    <div>
                        <span class="text-gray">Client ID: </span>
                        <span class="fw-500 pt-1">{{ $order->paymentWithReward->client_id }}</span>
                    </div>
                    <div>
                        <span class="text-gray pt-1">Bank Name: </span>
                        <span class="fw-500 pt-1">{{ $order->paymentWithReward->bank_name }}</span>
                    </div>
                    <div>
                        <span class="text-gray pt-1">Card Holder Name: </span>
                        <span class="fw-500 pt-1">{{ $order->paymentWithReward->card_holder_name }}</span>
                    </div>
                    <div>
                        <span class="text-gray pt-1">Card Holder Phone No: </span>
                        <span class="fw-500 pt-1">{{ $order->paymentWithReward->card_holder_phone }}</span>
                    </div>
                </div>
            </div>
        @endif

        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Item Name</th>
                    <th class="text-center">Rate</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Size</th>
                    <th class="text-center">Color</th>
                    <th class="text-right">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->products as $product)
                    @php
                        $price = $product->pivot->price > 0 ? $product->pivot->price : ($product->discount_price > 0 ? $product->discount_price : $product->price);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}.</td>
                        <td>
                            <span style="text-transform: capitalize">{{ $product->name }}</span>
                            <p class="pt-1 text-gray product-des">
                                {{ Str::limit($product->short_description, 60, '...') }}
                            </p>
                        </td>
                        <td class="text-center fw-400 currencyFont">{{ showCurrency($price) }}</td>
                        <td class="text-center">{{ $product->pivot->quantity }}</td>
                        <td class="text-center">{{ $product->pivot->size ?? 'N/A' }}</td>
                        <td class="text-center">{{ $product->pivot->color ?? 'N/A' }}</td>
                        <td class="text-right fw-400">
                            <span class="currencyFont">{{ showCurrency($price * $product->pivot->quantity) }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="clearfix">
            <div class="invoice-total">
                <div class="display-table w-full pt-2">
                    <p class="table-cell">Subtotal</p>
                    <p class="table-cell text-right currencyFont fw-400">
                        {{ showCurrency($order->total_amount) }}
                    </p>
                </div>
                <div class="display-table w-full pt-2">
                    <p class="table-cell">Discount</p>
                    <p class="table-cell text-right currencyFont fw-400">
                        {{ showCurrency($order->coupon_discount) }}
                    </p>
                </div>
                <div class="display-table w-full pt-2">
                    <p class="table-cell">Delivery Charge</p>
                    <p class="table-cell text-right currencyFont fw-400">
                        {{ showCurrency($order->delivery_charge) }}
                    </p>
                </div>
                <div class="display-table w-full pt-2 border-top">
                    <p class="table-cell total">Total</p>
                    <p class="table-cell text-right total currencyFont fw-400" style="font-size: 20px">
                        {{ showCurrency($order->payable_amount) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p class="table-cell">Thanks for the business.</p>
        <div class="table-cell text-right">
            <span class="signature">Signature</span>
        </div>
    </div>

</body>

</html>
