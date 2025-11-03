@extends('front.master')
@section('title', __('Store Details'))
@section('stores_active', 'active bg-light')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ $store->name }}</h2>
                <div class="page-title-right">
                    <a href="{{ route('admin.stores.edit', $store->id) }}" class="btn btn-warning">
                        {{ __('Edit Store') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('Name') }}</label>
                    <p class="border form-control">{{ $store->name }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('Owner') }}</label>
                    <p class="border form-control">{{ $store->owner->name ?? '--' }}</p>
                </div>

                <div class="form-group col-md-12">
                    <label class="form-label">{{ __('Description') }}</label>
                    <p class="border form-control">{{ $store->description ?? '--' }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('Products Count') }}</label>
                    <p class="border form-control">{{ $store->products->count() }}</p>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('Created At') }}</label>
                    <p class="border form-control">{{ $store->created_at->format('Y-m-d') }}</p>
                </div>
            </div>

            <hr>

            <h5>{{ __('Products') }}</h5>
            <ul>
                @foreach ($store->products as $product)
                    <li>{{ $product->name }} - {{ $product->price }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
