@extends('front.master')
@section('title', __('lang.show_product'))
@section('products_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.show_product') }}</h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <!-- Product Name -->
                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.name') }}</label>
                    <p class="border form-control">{{ $product->name ?? '--' }}</p>
                </div>

                <!-- Product Category -->
                <div class="form-group col-md-6">
                    <label class="form-label">{{ __('lang.category') }}</label>
                    <p class="border form-control">{{ $product->category->name ?? '--' }}</p> <!-- Display category name -->
                </div>

                <!-- Created At -->
                <div class="form-group col-md-12">
                    <label class="form-label">{{ __('lang.created_at') }}</label>
                    <p class="border form-control">{{ $product->created_at->toFormattedDateString() ?? '--' }}</p>
                    <!-- Format the creation date -->
                </div>
            </div>
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
