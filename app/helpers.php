<?php

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('getDistance')) {
    /**
     * Calculate the distance between two geographical coordinates.
     *
     * @param  array  $firstLatLng  The first [latitude, longitude] coordinates
     * @param  array  $secondLatLng  The second [latitude, longitude] coordinates
     * @return float The distance between the two coordinates in kilometers
     */
    function getDistance(array $firstLatLng, array $secondLatLng): float
    {
        if (empty($firstLatLng) || empty($secondLatLng)) {
            return 0;
        }

        $theta = ($firstLatLng[1] - $secondLatLng[1]);
        $dist = sin(deg2rad($firstLatLng[0])) *
            sin(deg2rad($secondLatLng[0])) +
            cos(deg2rad($firstLatLng[0])) *
            cos(deg2rad($secondLatLng[0])) *
            cos(deg2rad($theta));

        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        return $miles * 1.609344;
    }
}

if (! function_exists('generalSetting')) {
    /**
     * Get the generale setting.
     *
     * @param  string|string['setting']|null $type
     */
    function generalSetting($type = null)
    {
        // Cache general setting data for  30 days
        $generalSetting = Cache::remember('generale_setting', 60 * 24 * 30, function () {
            return GeneralSetting::first();
        });

        if ($type == 'setting' || $type == null) {
            return $generalSetting;
        }

        return $generalSetting;
    }
}

if (! function_exists('showCurrency')) {

    /**
     * Show the currency in the given amount.
     *
     * @param  float  $amount
     */
    function showCurrency($amount = null): string
    {
        $generalSetting = generalSetting('setting');

        $currency = $generalSetting?->currency ?? '$';

        $amount = ($amount == 0 || $amount == null) ? 0 : $amount;

        if ($generalSetting?->currency_position == 'suffix') {
            return $amount.$currency;
        }

        return $currency.$amount;
    }
}

if (! function_exists('permissionName')) {

    /**
     * get the permission name for the customer readable.
     *
     * @param  string  $permission
     */
    function permissionName($permission): string
    {
        $suctomerReadAbleNames = config('acl.customerReadableNames');

        if (isset($suctomerReadAbleNames[$permission])) {
            return trans($suctomerReadAbleNames[$permission]);
        }

        return trans($permission);
    }
}
