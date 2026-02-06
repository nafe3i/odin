<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Liens - Odin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfbf7; }
        .organic-card { border-radius: 30px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .organic-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px -15px rgba(0,0,0,0.05); }
        .tag-pill { border-radius: 12px; }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <div class="max-w-6xl mx-auto px-6 py-12">
        
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-16 gap-6">
            <div>
                <nav class="flex items-center space-x-2 text-stone-400 text-sm mb-4 font-medium">
                    <a href="{{ route('dashboard') }}" class="hover:text-orange-500 transition">Dashboard</a>
                    <span>/</span>
                    <span class="text-stone-900">Tous mes liens</span>
                </nav>
                <h1 class="text-4xl font-extrabold text-stone-900 tracking-tight">Ma Bibliothèque</h1>
                <p class="text-stone-500 mt-2">Vous avez précieusement gardé <span class="font-bold text-stone-800">{{ $links->count() }}</span> pépites.</p>
            </div>
            
            <a href="{{ route('links.create') }}" class="inline-flex items-center justify-center px-8 py-4 bg-orange-500 text-white rounded-[20px] font-bold shadow-lg shadow-orange-200 hover:bg-orange-600 hover:-translate-y-1 transition-all">
                <i class="fas fa-plus-circle mr-2"></i> Ajouter un lien
            </a>
        </header>

        <div class="flex flex-wrap gap-3 mb-10">
            <span class="px-5 py-2 bg-stone-900 text-white tag-pill text-sm font-bold cursor-pointer">Tout voir</span>
            @foreach(auth()->user()->categorie as $cat)
                <span class="px-5 py-2 bg-white border border-stone-100 text-stone-500 tag-pill text-sm font-medium hover:border-orange-200 hover:text-orange-500 transition cursor-pointer">
                    {{ $cat->name }}
                </span>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($links as $link)
                <div class="bg-white p-7 organic-card border border-stone-100 shadow-sm flex flex-col justify-between h-full">
                    <div>
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-12 h-12 bg-stone-50 rounded-2xl flex items-center justify-center text-stone-400 group">
                                <i class="fas fa-link text-lg group-hover:text-orange-500 transition"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-stone-300 bg-stone-50 px-3 py-1 rounded-full">
                                {{ $link->categorie->name ?? 'Sans catégorie' }}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-stone-900 mb-3 leading-snug">
                            {{ $link->titre }}
                        </h3>
                        
                        <p class="text-stone-400 text-sm mb-6 line-clamp-2 italic">
                            {{ $link->description ?? 'Pas de description pour ce lien.' }}
                        </p>
                        <a href="{{ $link->url }}">{{ $link->url }}</a>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-stone-50 mt-auto">
                        <div class="flex space-x-1">
                            <a href="{{ route('links.edit', $link->id) }}" class="p-2 text-stone-300 hover:text-indigo-500 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('links.destroy', $link->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-stone-300 hover:text-rose-500 transition" onclick="return confirm('Supprimer ce lien ?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        
                        <a href="{{ $link->url }}" target="_blank" class="flex items-center text-sm font-bold text-orange-500 hover:text-orange-600 transition">
                            Ouvrir le lien <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-24 text-center">
                    <div class="w-20 h-20 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-6 text-orange-200">
                        <i class="fas fa-cloud text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-stone-800">Votre bibliothèque est vide</h2>
                    <p class="text-stone-400 mt-2 mb-8">C'est le moment idéal pour commencer à collectionner des idées.</p>
                    <a href="{{ route('links.create') }}" class="text-orange-500 font-bold border-b-2 border-orange-200 hover:border-orange-500 transition-all pb-1">
                        Enregistrer mon premier lien
                    </a>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>