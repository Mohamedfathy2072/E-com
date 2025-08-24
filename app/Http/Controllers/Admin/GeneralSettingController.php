<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralSettingRequest;
use App\Repositories\GeneralSettingRepository;

class GeneralSettingController extends Controller
{
    /**
     * Display a listing of the generale settings.
     */
    public function index()
    {
        return view('admin.generale-setting');
    }

    /**
     * Update the generale settings.
     */
    public function update(GeneralSettingRequest $request)
    {
        if (app()->environment() == 'local') {
            return back()->with('demoMode', 'You can not update the generale settings in demo mode');
        }

        // store generale settings from GeneralSettingRepository
        GeneralSettingRepository::updateByRequest($request);

        return back()->withSuccess(__('Generale settings updated successfully'));
    }
}
