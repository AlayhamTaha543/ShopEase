@extends('front.master')
@section('title', __('lang.add_new_user'))
@section('users_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.add_new_user') }}</h2>
                <div class="page-title-right">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        {{ __('lang.back_to_users') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- First Name -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.first_name') }}</label>
                        <input type="text" class="form-control" name="first_name" required
                            placeholder="{{ __('lang.enter_first_name') }}">
                    </div>

                    <!-- Last Name -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.last_name') }}</label>
                        <input type="text" class="form-control" name="last_name" required
                            placeholder="{{ __('lang.enter_last_name') }}">
                    </div>

                    <!-- Email -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.email') }}</label>
                        <input type="email" class="form-control" name="email" required
                            placeholder="{{ __('lang.enter_email') }}">
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.phone_number') }}</label>
                        <input type="text" class="form-control" name="phone_number" required
                            placeholder="{{ __('lang.enter_phone_number') }}">
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.date_of_birth') }}</label>
                        <input type="date" class="form-control" name="date_of_birth" required>
                    </div>

                    <!-- Status -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.status') }}</label>
                        <select class="form-control" name="status" required>
                            <option value="active">{{ __('lang.active') }}</option>
                            <option value="inactive">{{ __('lang.inactive') }}</option>
                        </select>
                    </div>

                    <!-- Profile Image -->
                    <div class="form-group col-12">
                        <label class="form-label">{{ __('lang.profile_image') }}</label>
                        <input type="file" class="form-control" name="profile_image">
                    </div>

                    <!-- Password -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.password') }}</label>
                        <input type="password" class="form-control" name="password" required
                            placeholder="{{ __('lang.enter_password') }}">
                    </div>

                    <!-- Password Confirmation -->
                    <div class="form-group col-12 col-md-6">
                        <label class="form-label">{{ __('lang.password_confirmation') }}</label>
                        <input type="password" class="form-control" name="password_confirmation" required
                            placeholder="{{ __('lang.confirm_password') }}">
                    </div>
                </div>

                <div class="form-group float-end mt-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('lang.close') }}</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">{{ __('lang.submit') }}</button>
                </div>

            </form>
        </div>
    </div>
@endsection
