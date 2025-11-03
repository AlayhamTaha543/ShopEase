@section('title', 'Admin Login')
<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('assets-front') }}/" data-template="vertical-menu-template-free">
@include('front.partials.authHead')

<body>
    <!-- Content -->
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <span class="app-brand-logo demo">
                            <!-- Your logo here -->
                            <img    style="margin-left: 70px;
}" src="{{ asset('assets-front/img/logo/logo.png') }}" alt="Logo" width="200" length="50">
                        </span>
                        <!-- /Logo -->
                        <h4 class="mb-2">Welcome Back, Admin! 👋</h4>
                        <p class="mb-4">Please sign in to your admin account to access the dashboard</p>

                        <form id="formAuthentication" class="mb-3" action="{{ route('admin.login') }}" method="POST">
                            @csrf <!-- Ensure CSRF token is included -->

                            <!-- Email Input -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email') }}" placeholder="Enter your email" required autofocus />
                            </div>

                            <!-- Password Input -->
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Password</label>

                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password" required
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember_me" name="remember" />
                                    <label class="form-check-label" for="remember_me"> Remember Me </label>
                                </div>
                            </div>

                            <!-- Sign In Button -->
                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                            </div>
                        </form>
                        </p>
                    </div>
                </div>
                <!-- /Login -->
            </div>
        </div>
    </div>
    <!-- / Content -->

    <!-- Core JS -->
    @include('front.partials.authScripts')
</body>

</html>
