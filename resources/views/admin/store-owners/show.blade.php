@extends('front.master')
@section('title', __('lang.show_store_owner'))
@section('store_owners_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.show_store_owner') }}</h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.first_name') }}</label>
                    <p class="border form-control">{{ $storeAdmin->first_name ?? '--' }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.last_name') }}</label>
                    <p class="border form-control">{{ $storeAdmin->last_name ?? '--' }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.email') }}</label>
                    <p class="border form-control">{{ $storeAdmin->email ?? '--' }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.phone_number') }}</label>
                    <p class="border form-control">{{ $storeAdmin->phone_number ?? '--' }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.status') }}</label>
                    <p class="border form-control">
                        <span class="badge {{ $storeAdmin->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ $storeAdmin->status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
