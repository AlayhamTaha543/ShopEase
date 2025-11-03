@extends('front.master')

@section('content')
    <div class="container">
        <h1>Edit Store</h1>

        {{-- Display validation errors if there are any --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.stores.update', $store->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Store Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $store->name) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="description">Store Description</label>
                <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $store->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="email">Store Owner Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="{{ old('email', $storeAdmin->email) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Store</button>
        </form>
    </div>
@endsection
