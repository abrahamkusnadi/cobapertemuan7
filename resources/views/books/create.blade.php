@extends('layout.master')

@section('content')

<h2>Add Book</h2>

<form action="{{ route('books.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Categories</label><br>

        @foreach($categories as $category)
            <input type="checkbox"
                   name="categories[]"
                   value="{{ $category->id }}">
            {{ $category->name }} <br>
        @endforeach
    </div>

    <button class="btn btn-primary">Save</button>
</form>

@endsection
