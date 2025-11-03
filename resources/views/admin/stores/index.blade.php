@extends('front.master')
@section('title', __('lang.stores'))
@section('stores_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.stores') }}</h2>
                <div class="page-title-right">
                    <a href="{{ route('admin.stores.create') }}" class="btn btn-primary">
                        {{ __('lang.add_new_store') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>{{ __('lang.store_name') }}</th>
                        <th>{{ __('lang.owner_name') }}</th>
                        <th>{{ __('lang.number_of_products') }}</th>
                        <th>{{ __('lang.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stores as $store)
                        <tr>
                            <td>{{ $store->name ?? '--' }}</td>
                            <td>
                                {{ $store->storeadmin ? $store->storeadmin->first_name . ' ' . $store->storeadmin->last_name : '--' }}
                            </td>
                            <td>{{ $store->products->count() }}</td>
                            <td>
                                <a href="{{ route('admin.stores.edit', $store->id) }}" class="btn btn-sm btn-warning">
                                    {{ __('lang.edit') }}
                                </a>
                                <a href="{{ route('admin.stores.show', $store->id) }}" class="btn btn-sm btn-info">
                                    {{ __('lang.view') }}
                                </a>
                                <form action="{{ route('admin.stores.destroy', $store->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('{{ __('lang.are_you_sure') }}')">
                                        {{ __('lang.delete') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $stores->links() }}
            </div>
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
