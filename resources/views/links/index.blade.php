<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Liens</title>
</head>
<body>
    <h1>Mes Liens - {{ auth()->user()->name }}</h1>

    @if(session('success'))
        <div style="color: green; background: #e6ffe6; padding: 10px; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <div>
        <a href="{{ route('links.create') }}">Créer un nouveau lien</a>
        <a href="{{ route('categorie.index') }}">Mes catégories</a>
    </div>

    <p>Total : {{ $links->count() }} liens</p>

    @forelse($links as $link)
        <div style="border: 1px solid #ccc; padding: 15px; margin: 10px 0;">
            <h3>
                <a href="{{ $link->url }}" target="_blank">{{ $link->titre }}</a>
            </h3>
            
            <p><strong>URL :</strong> {{ $link->url }}</p>
            
            <p><strong>Catégorie :</strong> {{ $link->categorie->name }}</p>
            
            <p><strong>Créé le :</strong> {{ $link->created_at->format('d/m/Y H:i') }}</p>

            <div>
                <a href="{{ route('links.edit', $link->id) }}">Modifier</a>
                
                <form action="{{ route('links.destroy', $link->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ce lien ?')">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p>Aucun lien trouvé.</p>
        <a href="{{ route('links.create') }}">Créer votre premier lien</a>
    @endforelse
</body>
</html>
