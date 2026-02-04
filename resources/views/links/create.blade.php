<form action="{{ route('links.store') }}" method="POST">
    @csrf
    
    <label>Titre :</label>
    <input type="text" name="titre" required>
    
    <label>URL :</label>
    <input type="url" name="url" required>
    
    <label>Catégorie :</label>
    <select name="categories_id" required>
        <option value="">Choisir une catégorie</option>
        @foreach($categories as $categorie)
            <option value="{{ $categorie->id }}">{{ $categorie->name }}</option>
        @endforeach
    </select>
    
    <button type="submit">Créer le lien</button>
</form>
