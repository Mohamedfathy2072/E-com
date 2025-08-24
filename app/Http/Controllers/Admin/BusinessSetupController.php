<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralSettingRequest;
use App\Repositories\GeneralSettingRepository;
use Illuminate\Support\Facades\Artisan;

class BusinessSetupController extends Controller
{
    /**
     * Display a listing of the business settings.
     */
    public function index()
    {
        $timezones = [];
        $timestamp = time();
        foreach (timezone_identifiers_list() as $key => $zone) {
            date_default_timezone_set($zone);
            $timezones[$key]['zone'] = $zone;
            $timezones[$key]['diff_from_GMT'] = 'UTC/GMT '.date('P', $timestamp);
        }

        return view('admin.business-setup.index', compact('timezones'));
    }

    /**
     * Update the business settings.
     */
    public function update(GeneralSettingRequest $request)
    {
        if (app()->environment() == 'local') {
            return back()->with('demoMode', 'You can not update the business settings in demo mode');
        }

        GeneralSettingRepository::updateOrCreateByRequest($request);

        if ($request->timezone != config('app.timezone')) {

            $response = $this->setEnv('APP_TIMEZONE', $request->timezone);

            if ($response['type'] == 'error') {
                return back()->with('alertError', [
                    'message' => 'Business settings updated but timezone not updated in .env file because '.$response['message'],
                    'message2' => 'Please change your .env file permission, set permission to 0777 and try again',
                ]);
            } else {
                Artisan::call('config:clear');
                Artisan::call('cache:clear');
            }
        }

        return back()->withSuccess(__('Business settings updated successfully'));
    }
}
