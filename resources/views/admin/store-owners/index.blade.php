@extends('front.master')
@section('title', __('lang.store_owners'))
@section('store_owners_active', 'active bg-light')
@includeIf("$directory.pushStyles")

@section('content')
    <!-- page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h2 class="h5 page-title">{{ __('lang.store_owners') }}</h2>

                <div class="page-title-right">
                    <a href="{{ route('admin.store-owners.create') }}" class="btn btn-primary">
                        {{ __('lang.add_new') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card mt-3" id="mainCont">
        <div class="card-body">
            {{-- Table --}}
            <div class="table-responsive">
                <table class="table align-middle table-nowrap font-size-14">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-primary" width="5%">#</th>
                            <th class="text-primary">{{ __('lang.name') }}</th>
                            <th class="text-primary">{{ __('lang.email') }}</th>
                            <th class="text-primary">{{ __('lang.status') }}</th>
                            <th class="text-primary" width="11%">{{ __('lang.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if ($storeOwners && $storeOwners->count() > 0)
                            @foreach ($storeOwners as $key => $storeOwner)
                                <tr>
                                    <td>{{ $storeOwners->firstItem() + $loop->index }}</td>
                                    <td>{{ $storeOwner->first_name }} {{ $storeOwner->last_name }}</td>
                                    <td>{{ $storeOwner->email }}</td>
                                    <td>
                                        <span
                                            class="badge {{ $storeOwner->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $storeOwner->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-primary dropdown-toggle btn-sm" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                {{ __('lang.actions') }} <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('admin.store-owners.show', ['storeAdmin' => $storeOwner]) }}"
                                                    class="dropdown-item">
                                                    <span class="bx bx-show-alt"></span>
                                                    {{ __('lang.show') }}
                                                </a>

                                                <a href="{{ route('admin.store-owners.edit', ['storeAdmin' => $storeOwner]) }}"
                                                    class="dropdown-item">
                                                    <span class="bx bx-edit-alt"></span>
                                                    {{ __('lang.edit') }}
                                                </a>

                                                <a href="{{ route('admin.store-owners.destroy', $storeOwner) }}"
                                                    class="dropdown-item"
                                                    onclick="event.preventDefault();
                                                     if(confirm('{{ __('lang.delete_store_owner') }}')) {
                                                         document.getElementById('delete-form-{{ $storeOwner->id }}').submit();
                                                     }">
                                                    <span class="bx bx-trash-alt"></span>
                                                    {{ __('lang.delete') }}
                                                </a>

                                                <form id="delete-form-{{ $storeOwner->id }}"
                                                    action="{{ route('admin.store-owners.destroy', $storeOwner) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center">{{ __('lang.no_data_found') }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($storeOwners && $storeOwners->count() > 0)
                {{ $storeOwners->appends(request()->query())->render('pagination::bootstrap-4') }}
            @endif
        </div>
    </div>
@endsection

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">{{ __('lang.confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalMessage">
                {{ __('lang.are_you_sure_delete') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">{{ __('lang.cancel') }}</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">{{ __('lang.delete') }}</button>
            </div>
        </div>
    </div>
</div>
@includeIf("$directory.scripts")
@includeIf("$directory.pushScripts")
