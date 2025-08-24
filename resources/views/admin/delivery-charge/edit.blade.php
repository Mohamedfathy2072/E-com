@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center">
            <i class="fa-solid fa-pencil-square"></i> {{__('Edit Delivery Charge')}}
        </div>
    </div>
    <form action="{{ route('admin.deliveryCharge.update', $deliveryCharge->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-xl-9 mx-auto">
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <x-select name="city_id" label="City" required="true">
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}" {{ $deliveryCharge->city_id == $city->id ? 'selected' : '' }}>
                                            {{ $city->name }}
                                        </option>
                                    @endforeach
                                </x-select>
                            </div>
                            <div class="col-md-6">
                                <x-input label="Delivery Charge" name="delivery_charge" :value="$deliveryCharge->charge" type="text" placeholder="Enter Delivery Charge" onlyNumber required="true"/>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-4">
                            <button class="btn btn-primary py-2 px-5">
                                {{__('Submit')}}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
