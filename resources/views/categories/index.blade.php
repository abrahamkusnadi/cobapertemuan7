@extends('layout.master')

@section('content')

<h2>Category List</h2>

<a href="{{ route('categories.create') }}" class="btn btn-success mb-3">Add Category</a>

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Action</th>
    </tr>

    @foreach ($categories as $category)
    <tr>
        <td>{{ $category->name }}</td>
        <td>
            <form action="{{ route('categories.delete', $category->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus category ini?')">
                @csrf
                <button class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
