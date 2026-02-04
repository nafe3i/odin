<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le lien</title>
</head>
<body>
    <h1>Modifier le lien</h1>

    @if($errors->any())
        <div style="color: red; background: #ffe6e6; padding: 10px; margin: 10px 0;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('links.update', $link->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin: 10px 0;">
            <label for="titre">Titre :</label><br>
            <input type="text" name="titre" id="titre" value="{{ $link->titre }}" required style="width: 300px; padding: 5px;">
        </div>
        
        <div style="margin: 10px 0;">
            <label for="url">URL :</label><br>
            <input type="url" name="url" id="url" value="{{ $link->url }}" required style="width: 300px; padding: 5px;">
        </div>
        
        <div style="margin: 10px 0;">
            <label for="categories_id">Catégorie :</label><br>
            <select name="categories_id" id="categories_id" required style="width: 300px; padding: 5px;">
                <option value="">Choisir une catégorie</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" 
                        {{ $link->categories_id == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div style="margin: 20px 0;">
            <button type="submit" style="padding: 10px 20px; background: #007cba; color: white; border: none;">
                Mettre à jour
            </button>
            <a href="{{ route('links.index') }}" style="margin-left: 10px;">Annuler</a>
        </div>
    </form>
</body>
</html>
