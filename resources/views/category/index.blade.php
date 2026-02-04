<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
    <h1>
        la liste de categorie de user {{ auth()->user()->name }}
    </h1>
    {{ $category->count() }}
    @forelse($category as $categor)
        <li>{{$categor->name}}</li>
        <li>{{ $categor->user->email }}</li>
    @empty
        <p>no category found</p>
    @endforelse
</body>
</html>