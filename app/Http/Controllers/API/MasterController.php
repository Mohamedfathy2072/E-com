<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\LanguageResource;
use App\Http\Resources\PaymentGatewayResource;
use App\Http\Resources\SocialLinkResource;
use App\Models\GeneralSetting;
use App\Models\PaymentGateway;
use App\Models\SocialLink;
use App\Repositories\LanguageRepository;
use App\Models\VerifyManage;
use App\Repositories\ThemeColorRepository;
use Illuminate\Support\Facades\Cache;

class MasterController extends Controller
{
    /**
     * Get master data for all.
     *
     * @return mixed
     */
    public function index()
    {
        $generalSetting = Cache::rememberForever('generale_setting', function () {
            return GeneralSetting::first();
        });

        $paymentGateways = Cache::rememberForever('payment_gateway', function () {
            return PaymentGateway::where('is_active', true)->get();
        });

        $verifyManage = Cache::rememberForever('verify_manage', function () {
            return VerifyManage::first();
        });

        $socialLinks = SocialLink::whereNotNull('link')->get();

        $themeColor = ThemeColorRepository::query()->where('is_default', true)->first();

        $themeColors = (object) [
            'primary' => $themeColor ? $themeColor['primary'] : '#22A699',
            'primary50' => $themeColor ? $themeColor['variant_50'] : '#fdecf0',
            'primary100' => $themeColor ? $themeColor['variant_100'] : '#fcdae1',
            'primary200' => $themeColor ? $themeColor['variant_200'] : '#f8b5c4',
            'primary300' => $themeColor ? $themeColor['variant_300'] : '#f58fa6',
            'primary400' => $themeColor ? $themeColor['variant_400'] : '#f16a89',
            'primary500' => $themeColor ? $themeColor['variant_500'] : '#22A699',
            'primary600' => $themeColor ? $themeColor['variant_600'] : '#d63e60',
            'primary700' => $themeColor ? $themeColor['variant_700'] : '#be3756',
            'primary800' => $themeColor ? $themeColor['variant_800'] : '#a7304b',
            'primary900' => $themeColor ? $themeColor['variant_900'] : '#8f2940',
            'primary950' => $themeColor ? $themeColor['variant_950'] : '#772336',
        ];

        $languages = Cache::remember('languages', 60 * 24, function () {
            return LanguageRepository::getAll();
        });

        return $this->json('Master data', [
            'currency' => [
                'symbol' => $generalSetting?->currency ?? '$',
                'position' => $generalSetting?->currency_position ?? 'prefix',
            ],
            'show_download_app' => (bool) ($generalSetting?->show_download_app ?? true),
            'google_playstore_link' => $generalSetting?->google_playstore_url ?? null,
            'app_store_link' => $generalSetting?->app_store_url ?? null,
            'payment_gateways' => PaymentGatewayResource::collection($paymentGateways),
            'payment_with_reward' => (bool) ($generalSetting?->payment_with_reward ?? false),
            'mobile' => $generalSetting?->footer_phone ?? '+88 01365 236 543',
            'email' => $generalSetting?->footer_email ?? 'support@alicom.com',
            'address' => $generalSetting?->address ?? 'Dhaka, Bangladesh',
            'web_show_footer' => (bool) ($generalSetting?->show_footer ?? true),
            'web_footer_text' => $generalSetting?->footer_text ?? 'All right reserved by RazinSoft',
            'web_footer_description' => $generalSetting?->footer_description ?? 'The ultimate all-in-one solution for your eCommerce business worldwide.',
            'web_logo' => $generalSetting?->logo ?? asset('assets/logo.png'),
            'web_footer_logo' => $generalSetting?->footerLogo ?? asset('assets/logoWhite.png'),
            'app_name' => $generalSetting?->name ?? config('app.name'),
            'app_logo' => $generalSetting?->appLogo ?? asset('assets/favicon.png'),
            'footer_qr' => $generalSetting?->footerQr ?? null,
            'social_links' => SocialLinkResource::collection($socialLinks),
            'theme_colors' => $themeColors,
            'pusher_app_key' => config('broadcasting.connections.pusher.key'),
            'pusher_app_cluster' => config('broadcasting.connections.pusher.options.cluster'),
            'app_environment' => config('app.env'),
            'languages' => LanguageResource::collection($languages),
            'register_otp_verify' => (bool) ($verifyManage?->register_otp ?? false),
            'register_otp_type' => $verifyManage?->register_otp_type ?? 'phone',
            'forgot_otp_type' => $verifyManage?->forgot_otp_type ?? 'phone',
        ]);
    }
}
