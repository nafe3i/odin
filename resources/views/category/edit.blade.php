<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier catégorie</title>
</head>
<body>
    <h1>Modification de la catégorie de {{ $categorie->user->name }}</h1>
    
    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <form action="{{ route('categorie.update', $categorie->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div>
            <label for="name">Nom :</label>
            <input type="text" name="name" id="name" value="{{ $categorie->name }}" required>
        </div>
        
        <div>
            <label for="description">Description :</label>
            <textarea name="description" id="description">{{ $categorie->description }}</textarea>
        </div>
        
        <button type="submit">Modifier</button>
    </form>
    
    <a href="{{ route('categorie.index') }}">Retour à la liste</a>
</body>
</html>
