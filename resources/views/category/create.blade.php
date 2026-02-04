<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une catégorie</title>
</head>
<body>
    <h1>Créer une nouvelle catégorie</h1>

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('categorie.store') }}" method="POST">
        @csrf
        
        <div>
            <label for="name">Nom :</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="description">Description :</label>
            <textarea name="description" id="description">{{ old('description') }}</textarea>
        </div>

        <button type="submit">Créer la catégorie</button>
    </form>

    <a href="{{ route('categorie.index') }}">Retour à la liste</a>
</body>
</html>
