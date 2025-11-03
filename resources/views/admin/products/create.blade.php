@extends('front.master')

@section('title', __('lang.add_new_product'))
@section('products_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.add_new_product') }}</h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="post" id="add_form">
                @csrf
                <div id="add_form_messages"></div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.name') }}</label>
                        <input type="text" class="form-control" name="name"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.name') }}" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.category') }}</label>
                        <select class="form-control" name="category_id" required>
                            <option value="">{{ __('lang.select_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group float-end mt-3">
                    <button type="submit" class="btn btn-primary" id="submit_add_form">
                        {{ __('lang.submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
