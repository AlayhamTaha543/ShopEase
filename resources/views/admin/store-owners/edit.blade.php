@extends('front.master')
@section('title', __('lang.edit_store_owner'))
@section('store_owners_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.edit_store_owner') }}</h2>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.store-owners.update', ['storeAdmin' => $storeAdmin]) }}" method="post"
                id="edit_form" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div id="edit_form_messages"></div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.first_name') }}</label>
                        <input type="text" class="border form-control" name="first_name"
                            value="{{ old('first_name', $storeAdmin->first_name) }}"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.first_name') }}...">
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.last_name') }}</label>
                        <input type="text" class="border form-control" name="last_name"
                            value="{{ old('last_name', $storeAdmin->last_name) }}"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.last_name') }}...">
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.email') }}</label>
                        <input type="email" class="border form-control" name="email"
                            value="{{ old('email', $storeAdmin->email) }}"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.email') }}...">
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.phone_number') }}</label>
                        <input type="text" class="border form-control" name="phone_number"
                            value="{{ old('phone_number', $storeAdmin->phone_number) }}"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.phone_number') }}...">
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.password') }}</label>
                        <input type="password" class="border form-control" name="password"
                            placeholder="{{ __('lang.please_enter') }} {{ __('lang.password') }}...">
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.confirm_password') }}</label>
                        <input type="password" class="border form-control" name="password_confirmation"
                            placeholder="{{ __('lang.please_confirm') }} {{ __('lang.password') }}...">
                    </div>

                    <div class="form-group col-md-6">
                        <label class="form-label">{{ __('lang.status') }}</label>
                        <select class="form-control" name="status">
                            <option value="active" {{ old('status', $storeAdmin->status) == 'active' ? 'selected' : '' }}>
                                {{ __('lang.active') }}
                            </option>
                            <option value="inactive"
                                {{ old('status', $storeAdmin->status) == 'inactive' ? 'selected' : '' }}>
                                {{ __('lang.inactive') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="form-group float-end mt-3">
                    <button type="submit" class="btn btn-primary" id="submit_edit_form">{{ __('lang.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
