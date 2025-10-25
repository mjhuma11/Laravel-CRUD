<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>
<body>
    {{-- show article details --}}
    <div class="container mt-5">
        <h1>{{ $article->title }}</h1>
        <p>{{ $article->details }}</p>
        @if($article->image)
            <img src="{{ asset('storage/articles/' . $article->image) }}" alt="Image" width="300">
        @endif
        <p>Status: {{ $article->status }}</p>
        <p>Tags: {{ $article->tags }}</p>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary mt-3">Back to Articles</a>
</body>
</html>