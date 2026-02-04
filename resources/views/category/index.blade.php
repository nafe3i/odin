<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Catégories</title>
</head>

<body>
    <h1>
        Liste des catégories de {{ auth()->user()->name }}
    </h1>
    <a href="{{ route('links.index') }}">Mes liens</a>
    <a href="{{ route('links.create') }}">Créer un lien</a>

    <p>Nombre total : {{ $category->count() }}</p>

    <ul>
        @forelse($category as $categorie)
            <li>
                <strong>{{ $categorie->name }}</strong>
                @if($categorie->description)
                    - {{ $categorie->description }}
                @endif
                <a href="{{ route('categorie.edit', $categorie->id) }}">Modifier</a>
                <form action="{{ route('categorie.destroy', $categorie->id) }}" method="post" style="display: inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        @empty
            <p>Aucune catégorie trouvée</p>
        @endforelse
    </ul>

    <a href="{{ route('categorie.create') }}">Créer une nouvelle catégorie</a>
</body>

</html>