@extends('front.master')
@section('title', __('lang.edit_product'))
@section('products_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.edit_product') }}</h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Show validation errors if there are any -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product) }}" method="post" id="edit_form">
                @csrf
                @method('PUT')
                <div id="edit_form_messages"></div>

                <div class="row">
                    <!-- Product Name -->
                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.name') }}</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $product->name) }}"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.name') }}">
                    </div>

                    <!-- Category Selection -->
                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.category') }}</label>
                        <select class="form-control" name="category_id">
                            @foreach ($categories as $category)
                                <!-- Assuming you have a list of categories -->
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group float-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        {{ __('lang.submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
