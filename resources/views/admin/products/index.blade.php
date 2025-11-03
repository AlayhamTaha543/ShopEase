@extends('front.master')
@section('title', __('lang.products'))
@section('products_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.products') }}</h2>
                <div class="page-title-right">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        {{ __('lang.add_new') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <x-filteration :modelName="App\Models\Product::class">
        <div class="row">
            <div class="col-md-4">
                <label class="label-filter">{{ __('lang.name') }}</label>
                <input type="text" name="word" class="form-control"
                    placeholder="{{ __('lang.please_enter') }} {{ __('lang.name') }}"
                    value="{{ request()->input('word') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">{{ __('lang.status') }}</label>
                <select name="status" class="form-control">
                    <option value="">{{ __('lang.all') }}</option>
                    <option value="active" {{ request()->input('status') == 'active' ? 'selected' : '' }}>
                        {{ __('lang.active') }}
                    </option>
                    <option value="inactive" {{ request()->input('status') == 'inactive' ? 'selected' : '' }}>
                        {{ __('lang.inactive') }}
                    </option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label-filteration">{{ __('lang.date') }}</label>
                <div class="input-group">
                    <input type="date" class="form-control" name="start" placeholder="{{ __('lang.date_from') }}"
                        value="{{ request()->input('start') }}" />
                    <input type="date" class="form-control" name="end" placeholder="{{ __('lang.date_to') }}"
                        value="{{ request()->input('end') }}" />
                </div>
            </div>
        </div>
    </x-filteration>

    <div class="card mt-3" id="mainCont">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-nowrap font-size-14">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-primary" width="5%">#</th>
                            <th class="text-primary">{{ __('lang.name') }}</th>
                            <th class="text-primary">{{ __('lang.price') }}</th>
                            <th class="text-primary">{{ __('lang.status') }}</th>
                            <th class="text-primary" width="11%">{{ __('lang.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['data'] as $key => $product)
                            <tr>
                                <td>{{ $data['data']->firstItem() + $loop->index }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->price }}</td>
                                <td>
                                    <span class="badge {{ $product->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $product->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-primary dropdown-toggle btn-sm" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            {{ __('lang.actions') }} <i class="mdi mdi-chevron-down"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a href="{{ route('admin.products.show', $product) }}" class="dropdown-item">
                                                <span class="bx bx-show-alt"></span>
                                                {{ __('lang.show') }}
                                            </a>
                                            <a href="{{ route('admin.products.edit', $product) }}" class="dropdown-item">
                                                <span class="bx bx-edit-alt"></span>
                                                {{ __('lang.edit') }}
                                            </a>
                                            <a href="{{ route('admin.products.destroy', $product) }}" class="dropdown-item"
                                                onclick="event.preventDefault();
                                                     if(confirm('{{ __('lang.delete_product') }}')) {
                                                         document.getElementById('delete-form-{{ $product->id }}').submit();
                                                     }">
                                                <span class="bx bx-trash-alt"></span>
                                                {{ __('lang.delete') }}
                                            </a>

                                            <form id="delete-form-{{ $product->id }}"
                                                action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('lang.no_data_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $data['data']->appends(request()->query())->render('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection

@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
