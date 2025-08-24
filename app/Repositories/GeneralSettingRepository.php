<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Http\Requests\GeneralSettingRequest;
use App\Models\GeneralSetting;
use App\Models\Media;

class GeneralSettingRepository extends Repository
{
    /**
     * Get the model used by the repository.
     *
     * @return string
     */
    public static function model()
    {
        return GeneralSetting::class;
    }

    /**
     * Update the generale setting using the provided request.
     */
    public static function updateByRequest(GeneralSettingRequest $request): void
    {
        $generalSetting = GeneralSetting::first();

        $faveIcon = self::faviconUpdate($request, $generalSetting?->mediaFavicon);
        $logo = self::logoUpdate($request, $generalSetting?->mediaLogo);
        $appLogo = self::appLogoUpdate($request, $generalSetting?->mediaAppLogo);
        $footerLogo = self::footerLogoUpdate($request, $generalSetting?->mediaFooterLogo);
        $footerQr = self::footerQrUpdate($request, $generalSetting?->mediaFooterQr);

        self::query()->updateOrCreate(
            [
                'id' => $generalSetting?->id ?? null,
            ],
            [
                'name' => $request->name,
                'title' => $request->title,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'address' => $request->address,
                'show_download_app' => $request->show_download_app ? true : false,
                'google_playstore_url' => $request->google_playstore_url,
                'app_store_url' => $request->app_store_url,
                'currency' => $request->currency,
                'currency_position' => $request->currency_position,
                'direction' => $request->direction,
                'favicon_id' => $faveIcon?->id ?? $generalSetting?->favicon_id,
                'logo_id' => $logo?->id ?? $generalSetting?->logo_id,
                'show_footer' => $request->show_footer ? true : false,
                'footer_phone' => $request->footer_phone,
                'footer_email' => $request->footer_email,
                'footer_text' => $request->footer_text,
                'footer_description' => $request->footer_description,
                'footer_logo_id' => $footerLogo?->id ?? $generalSetting?->footer_logo_id,
                'footer_qrcode_id' => $footerQr?->id ?? $generalSetting?->footer_qrcode_id,
                'app_logo_id' => $appLogo?->id ?? $generalSetting?->app_logo_id,
            ]
        );
    }

    /**
     * Update the logo using the provided request and logo.
     *
     * @param  Media  $logo
     */
    public static function logoUpdate($request, $media): ?Media
    {
        if ($request->hasFile('logo') && $media != null) {
            return MediaRepository::updateByRequest($request->logo, 'logo', 'image', $media);
        }

        if ($request->hasFile('logo') && $media == null) {
            return MediaRepository::storeByRequest($request->logo, 'logo', 'image');
        }

        return null;
    }

    /**
     * Update the app logo using the provided request.
     *
     * @param  Media  $logo
     */
    public static function appLogoUpdate($request, $media): ?Media
    {
        if ($request->hasFile('app_logo') && $media != null) {
            return MediaRepository::updateByRequest($request->app_logo, 'logo', 'image', $media);
        }

        if ($request->hasFile('app_logo') && $media == null) {
            return MediaRepository::storeByRequest($request->app_logo, 'logo', 'image');
        }

        return null;
    }

    /**
     * Update the favicon using the provided request and favicon.
     *
     * @param  Media  $favicon
     */
    public static function faviconUpdate($request, $media): ?Media
    {
        if ($request->hasFile('favicon') && $media != null) {
            return MediaRepository::updateByRequest($request->favicon, 'favicon', 'image', $media);
        }

        if ($request->hasFile('favicon') && $media == null) {
            return MediaRepository::storeByRequest($request->favicon, 'favicon', 'image');
        }

        return null;
    }

    /**
     * Update or create the fronted footer logo.
     *
     * @param  Media  $favicon
     */
    public static function footerLogoUpdate($request, $media): ?Media
    {
        if ($request->hasFile('footer_logo') && $media != null) {
            return MediaRepository::updateByRequest($request->footer_logo, 'logo', 'image', $media);
        }

        if ($request->hasFile('footer_logo') && $media == null) {
            return MediaRepository::storeByRequest($request->footer_logo, 'logo', 'image');
        }

        return null;
    }

    /**
     * Update or create the fronted footer qr scanner.
     *
     * @param  Media  $favicon
     */
    public static function footerQrUpdate($request, $media): ?Media
    {
        if ($request->hasFile('footer_qrcode') && $media != null) {
            return MediaRepository::updateByRequest($request->footer_qrcode, 'qrscanner', 'image', $media);
        }

        if ($request->hasFile('footer_qrcode') && $media == null) {
            return MediaRepository::storeByRequest($request->footer_qrcode, 'qrscanner', 'image');
        }

        return null;
    }

    /**
     * Update the generale setting using the provided request.
     */
    public static function updateOrCreateByRequest($request): GeneralSetting
    {
        $generalSetting = self::query()->first();

        return self::query()->updateOrCreate([
            'id' => $generalSetting?->id ?? null,
        ], [
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'currency_position' => $request->currency_position,
            'payment_with_reward' => $request->payment_with_reward ? true : false,
            'estimated_delivery_time' => $request->estimated_delivery_time,
        ]);
    }

    /**
     * update withdeaw info
     */
    public static function updateOrCreateWithdrawSetting($request): GeneralSetting
    {
        $generalSetting = self::query()->first();

        return self::query()->updateOrCreate([
            'id' => $generalSetting?->id ?? null,
        ], [
            'min_withdraw' => $request->min_withdraw,
            'max_withdraw' => $request->max_withdraw,
            'withdraw_request' => $request->withdraw_request,
        ]);
    }

    /**
     * setup theme colors
     */
    public static function updateOrCreateThemeColor($request): GeneralSetting
    {
        $generalSetting = self::query()->first();

        return self::query()->updateOrCreate([
            'id' => $generalSetting?->id ?? null,
        ], [
            'primary_color' => $request->primary_color ?? '#8b5cf6',
            'secondary_color' => $request->secondary_color ?? '#ede9fe',
        ]);
    }
}
