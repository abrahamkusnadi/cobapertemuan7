@extends('layout.master')

@section('content')

<h2>Book List</h2>

<a href="{{ route('books.create') }}" class="btn btn-success mb-3">Add Book</a>

<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Categories</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    @foreach ($books as $book)
    <tr>
        <td>{{ $book->title }}</td>

        <td>
            @foreach ($book->categories as $category)
                {{ $category->name }} <br>
            @endforeach
        </td>

        <td>
            Rp {{ number_format($book->price, 0, ',', '.') }}
        </td>

        <td>
            <form action="{{ route('books.delete', $book->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus book ini?')">
                @csrf
                <button class="btn btn-danger">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
