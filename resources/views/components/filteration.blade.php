@props(['modelName'])

<form action="{{ request()->url() }}" method="GET">
    <div class="card mb-3">
        <div class="card-body">
            {{ $slot }}

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <select name="perpage" class="form-control" onchange="this.form.submit()">
                                <option value="10" {{ request('perpage', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('perpage') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('perpage') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('perpage') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">{{ __('lang.filter') }}</button>
                            <a href="{{ request()->url() }}" class="btn btn-secondary">{{ __('lang.reset') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
