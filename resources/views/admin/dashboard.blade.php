@extends('front.master')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="row">
        <!-- Business Overview -->
        <div class="col-lg-4 col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets-front') }}/img/icons/unicons/chart-success.png" alt="Business Overview"
                                class="rounded" />
                        </div>
                    </div>
                    <h5 class="card-title text-primary mb-3">Business Overview</h5>
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="card-title mb-1">{{ $totalOrders }}</h3>
                            <span>Total Orders</span>
                        </div>
                        <div>
                            <h3 class="card-title mb-1">{{ $totalStores }}</h3>
                            <span>Total Stores</span>
                        </div>
                        <div>
                            <h3 class="card-title mb-1">{{ $totalProducts }}</h3>
                            <span>Total Products</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Statistics -->
        <div class="col-lg-4 col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets-front') }}/img/icons/unicons/wallet-info.png" alt="User Statistics"
                                class="rounded" />
                        </div>
                    </div>
                    <h5 class="card-title text-info mb-3">User Statistics</h5>
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="card-title mb-1">{{ $totalUsers }}</h3>
                            <span>Total Users</span>
                        </div>
                        <div>
                            <h3 class="card-title mb-1">{{ $storeOwners }}</h3>
                            <span>Store Owners</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Overview -->
        <div class="col-lg-4 col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets-front') }}/img/icons/unicons/paypal.png" alt="Financial Overview"
                                class="rounded" />
                        </div>
                    </div>
                    <h5 class="card-title text-success mb-3">Financial Overview</h5>
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="card-title mb-1">${{ number_format($totalRevenue, 2) }}</h3>
                            <span>Total Revenue</span>
                        </div>
                        <div>
                            <h3 class="card-title mb-1">${{ number_format($monthlyRevenue, 2) }}</h3>
                            <span>Monthly Revenue</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Charts and Detailed Statistics -->
    <div class="row">
        <!-- Total Revenue Chart -->
        <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
            <div class="card">
                <div class="row row-bordered g-0">
                    <div class="col-md-8">
                        <h5 class="card-header m-0 me-2 pb-3">Total Revenue</h5>
                        <div id="totalRevenueChart" class="px-2"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Statistics -->
        <div class="col-md-6 col-lg-4 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Order Statistics</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div id="orderStatisticsChart"></div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Add any custom JavaScript for charts or dynamic content
    </script>
@endpush
