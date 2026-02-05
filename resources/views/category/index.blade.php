<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Catégories - Odin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fdfbf7; 
        }
        .soft-shadow { box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.04); }
        .organic-card { border-radius: 32px; transition: all 0.3s ease; }
        .organic-card:hover { transform: translateY(-4px); shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08); }
        .btn-pill { border-radius: 16px; transition: all 0.2s; }
    </style>
</head>
<body class="text-stone-800">

    <div class="max-w-6xl mx-auto px-6 py-10">
        
        <div class="flex items-center justify-between mb-12">
            <a href="{{ route('dashboard') }}" class="flex items-center text-stone-400 hover:text-orange-500 transition">
                <i class="fas fa-arrow-left mr-2 text-sm"></i> Retour au tableau de bord
            </a>
            <div class="flex space-x-4">
                <a href="{{ route('links.index') }}" class="text-stone-500 hover:text-stone-900 font-medium text-sm">Mes liens</a>
                <a href="{{ route('links.create') }}" class="text-stone-500 hover:text-stone-900 font-medium text-sm">Ajouter un lien</a>
            </div>
        </div>

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
            <div>
                <span class="text-orange-500 font-bold uppercase text-xs tracking-[0.2em]">Organisation</span>
                <h1 class="text-4xl font-extrabold text-stone-900 mt-2">
                    Vos Espaces <span class="text-stone-400 font-light">({{ $category->count() }})</span>
                </h1>
            </div>
            <a href="{{ route('categorie.create') }}" class="inline-flex items-center px-6 py-4 bg-stone-900 text-white btn-pill font-bold shadow-xl shadow-stone-200 hover:bg-orange-600 transition-colors">
                <i class="fas fa-plus mr-2 text-sm"></i> Créer un nouvel espace
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($category as $categorie)
                <div class="bg-white p-8 organic-card border border-stone-100 soft-shadow flex flex-col h-full">
                    <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-folder-open"></i>
                    </div>

                    <h3 class="text-xl font-bold text-stone-900 mb-2 truncate">{{ $categorie->name }}</h3>
                    
                    <p class="text-stone-500 text-sm leading-relaxed mb-8 flex-grow">
                        {{ $categorie->description ?? 'Aucune description n’a encore été ajoutée à cet espace.' }}
                    </p>

                    <div class="flex items-center justify-between pt-6 border-t border-stone-50">
                        <div class="flex space-x-2">
                            <a href="{{ route('categorie.edit', $categorie->id) }}" class="p-2 text-stone-400 hover:text-blue-500 transition" title="Modifier">
                                <i class="fas fa-pen text-sm"></i>
                            </a>
                            <form action="{{ route('categorie.destroy', $categorie->id) }}" method="post" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-stone-400 hover:text-rose-500 transition" onclick="return confirm('Supprimer cet espace ?')" title="Supprimer">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                        
                        <a href="{{ route('categorie.show', $categorie->id) }}" class="text-xs font-bold uppercase tracking-widest text-orange-500 hover:text-orange-600">
                            Explorer <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-stone-50 organic-card border-2 border-dashed border-stone-200">
                    <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4 text-stone-300">
                        <i class="fas fa-ghost text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-stone-600">Tout est vide ici...</h3>
                    <p class="text-stone-400 mb-6">Commencez par créer votre première catégorie pour organiser vos pépites.</p>
                    <a href="{{ route('categorie.create') }}" class="inline-block text-orange-500 font-bold border-b-2 border-orange-200 hover:border-orange-500 transition-all">
                        Créer une catégorie maintenant
                    </a>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>