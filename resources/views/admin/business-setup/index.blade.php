@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-buildings"></i> {{ __('Business Settings') }}
        </div>
    </div>

    <div class="mt-4">
        <div class="shop-nav">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.business-setting.index') ? 'active' : '' }}"
                        href="{{ route('admin.business-setting.index') }}">
                        {{ __('Basic Info') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <form action="{{ route('admin.business-setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!--######## Basic Information ##########-->
        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 border-bottom pb-2">
                    <i class="bi bi-briefcase-fill"></i>
                    <h5 class="mb-0">{{ __('Business Information') }}</h5>
                </div>

                <div class="row">
                    <div class="col-lg-4 mt-4">
                        <x-input type="text" label="Company Name" name="name"
                            placeholder="Enter Company Name / Business Name" :value="$generalSetting?->name" />
                    </div>

                    <div class="col-lg-4 mt-4">
                        <x-input type="text" label="Company Email" name="email" placeholder="Enter Company Email"
                            :value="$generalSetting?->email" />
                    </div>

                    <div class="col-lg-4 mt-4">
                        <x-input type="text" label="Company Phone" name="mobile" placeholder="Enter Company Phone"
                            :value="$generalSetting?->mobile" />
                    </div>

                    <div class="col-lg-4 mt-4">
                        <label class="form-label">
                            {{ __('Currency Position') }}
                        </label>
                        <div class="d-flex flex-wrap align-items-center gap-5 border rounded fw-medium"
                            style="padding: 10px;">
                            <div class="flex-grow-1">
                                <input type="radio" name="currency_position" value="prefix" class="form-check-input"
                                    id="prefix" {{ $generalSetting?->currency_position == 'prefix' ? 'checked' : '' }}>
                                <label for="prefix" class="m-0">($) {{ __('Left') }}</label>
                            </div>

                            <div class="flex-grow-1 d-flex align-items-center gap-2">
                                <input type="radio" name="currency_position" value="suffix" class="form-check-input"
                                    id="suffix" {{ $generalSetting?->currency_position == 'suffix' ? 'checked' : '' }}>
                                <label for="suffix" class="m-0">{{ __('Right') }} ($)</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4">
                        <label class="form-label">
                            {{ __('Payment with reward point') }}
                        </label>
                        <div class="d-flex justify-content-between align-items-center border rounded fw-medium"
                            style="padding: 10px;">
                            <label for="toggle"> {{ __('Enable/Disable') }} </label>
                            <label class="switch mb-0">
                                <input id="toggle" type="checkbox" {{ $generalSetting?->payment_with_reward ? 'checked' : '' }}
                                    name="payment_with_reward">
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4">
                        <x-input type="text" name="estimated_delivery_time" label="Estimated Delivery Days"
                            :value="$generalSetting?->estimated_delivery_time ?? 5" onlyNumber="true" required="true" />
                    </div>

                    <div class="col-lg-4 mt-4">
                        <x-select name="timezone" label="Time Zone">
                            @foreach ($timezones as $timezone)
                                <option value="{{ $timezone['zone'] }}"
                                    {{ config('app.timezone') == $timezone['zone'] ? 'selected' : '' }}>
                                    {{ $timezone['diff_from_GMT'] . ' - ' . $timezone['zone'] }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>
                </div>
            </div>
        </div>

        <!--######## Theme Settings ##########-->
        <div class="row">
            <div class="col-lg-4">
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 border-bottom pb-2">
                            <i class="bi bi-palette-fill"></i>
                            <h5 class="mb-0">
                                {{ __('Theme Color Settings') }}
                            </h5>
                        </div>

                        <div class="d-flex align-items-center gap-5 mt-4 flex-wrap">
                            <div class="color-panel">
                                <span class="color-input"
                                    style="background: {{ $generalSetting?->primary_color ?? '#22A699' }}"></span>
                                <p class="color">
                                    {{ $generalSetting?->primary_color ?? '#22A699' }}
                                </p>
                                <label for="primary_color" class="color-label">
                                    {{ __('Primary Color') }}
                                </label>
                            </div>

                            <div class="color-panel">
                                <span class="color-input"
                                    style="background: {{ $generalSetting?->secondary_color ?? '#e9f6f5' }}"></span>
                                <p class="color">
                                    {{ $generalSetting?->secondary_color ?? '#e9f6f5' }}
                                </p>
                                <label for="secondary_color" class="color-label">
                                    {{ __('Secondary Color') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @hasPermission('admin.business-setting.update')
            <div class="d-flex justify-content-end mt-4 mb-3">
                <button type="submit" class="btn btn-primary py-2 px-3">
                    {{ __('Save And Update') }}
                </button>
            </div>
        @endhasPermission
    </form>
@endsection
