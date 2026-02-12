<!DOCTYPE html>
<html>
<head>
    <title>Book System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark p-3">
    <div class="container">
        <a href="{{ route('books.index') }}" class="navbar-brand">Book System</a>

        <div>
            <a href="{{ route('books.index') }}" class="btn btn-light btn-sm">Books</a>
            <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm">Categories</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
