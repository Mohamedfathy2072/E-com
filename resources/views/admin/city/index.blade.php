@extends('layouts.app')
@section('content')
    <div class="d-flex align-items-center flex-wrap gap-3 justify-content-between px-3">
        <h4>{{ __('Manage Cities') }}</h4>
    </div>

    <div class="container-fluid mt-3">

        <div class="my-3 card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                    <form action="">
                        <div class="input-group" style="max-width: 400px">
                            <input type="text" name="search" class="form-control"
                                placeholder="{{ __('Search by name') }}" value="{{ request('search') }}">
                            <button type="submit" class="input-group-text btn btn-primary">
                                <i class="fa fa-search"></i> {{ __('Search') }}
                            </button>
                        </div>
                    </form>

                    <div class="d-flex align-items-center flex-wrap gap-1">
                        @hasPermission('admin.city.create')
                            <a href="{{ route('admin.city.create') }}" class="btn py-2 btn-primary">
                                <i class="fa fa-plus-circle"></i>
                                {{ __('Add New') }}
                            </a>
                        @endhasPermission
                        @hasPermission('admin.city.import')
                            <a href="{{ route('admin.city.import') }}" class="btn py-2 btn-primary">
                                <i class="fa fa-upload"></i>
                                {{ __('Import') }}
                            </a>
                        @endhasPermission
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table border table-responsive-lg">
                        <thead>
                            <tr>
                                <th>{{ __('SL') }}</th>
                                <th class="text-center">{{ __('Country') }}</th>
                                <th class="text-center">{{ __('Name') }}</th>
                                <th class="text-center">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        @forelse($cities as $city)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}.
                                </td>

                                <td class="text-center">{{ $city->country->name }}</td>
                                <td class="text-center">{{ $city->name }}</td>

                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        @hasPermission('admin.city.edit')
                                            <a href="{{ route('admin.city.edit', $city->id) }}" class="btn btn-outline-info btn-sm circleIcon">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        @endhasPermission
                                        @hasPermission('admin.city.destroy')
                                            <a href="{{ route('admin.city.destroy', $city->id) }}" class="btn btn-outline-danger btn-sm deleteConfirm circleIcon">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        @endhasPermission
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center" colspan="100%">{{ __('No Data Found') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="my-3">
            {{ $cities->links() }}
        </div>

    </div>
@endsection

