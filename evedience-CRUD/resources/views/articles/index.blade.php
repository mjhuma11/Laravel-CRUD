<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>
<body>
    <h1>All Articles</h1>
    <a href="{{ route('articles.create') }}" class="btn btn-primary mb-3">Create New Article</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Image</th>
                <th>status</th>
                <th>Tags</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ Str::limit($article->details, 50) }}</td>
                <td>
                    @if($article->image)
                        <img src="{{ asset('storage/articles/' . $article->image) }}" alt="Image" width="100">
                    @else
                        N/A
                    @endif
                </td>
                <td>
                    {{ $article->status }}
                </td>
                <td>{{ $article->tags }}</td>
                <td>{{ $article->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            @endforeach
        </tbody>
    </table>
    {{ $articles->links('pagination::bootstrap-5') }}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>