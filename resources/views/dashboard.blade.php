<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Odin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fdfbf7; /* Fond crème très doux */
        }
        .soft-shadow { box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.04); }
        .organic-shape { border-radius: 40px; }
        .btn-organic { border-radius: 20px; transition: all 0.3s ease; }
        .btn-organic:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="text-stone-800">

    <div class="max-w-6xl mx-auto px-6 py-10">
        <nav class="flex justify-between items-center mb-16">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                    <span class="text-orange-600 font-bold">O.</span>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-stone-900">Odin</span>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('links.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Mes Liens</a>
                <a href="{{ route('categorie.index') }}" class="text-stone-500 hover:text-stone-900 font-medium transition">Dossiers</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-stone-100 text-stone-600 px-5 py-2 btn-organic font-semibold hover:bg-stone-200">
                        Quitter
                    </button>
                </form>
            </div>
        </nav>

        <header class="mb-12">
            <h1 class="text-5xl font-extrabold text-stone-900 mb-4 tracking-tight">
                Ravi de vous revoir, <span class="text-orange-500">{{ explode(' ', auth()->user()->name)[0] }}</span>.
            </h1>
            <p class="text-lg text-stone-500 max-w-lg leading-relaxed">
                Voici un aperçu de votre univers personnel. Tout est à sa place, exactement comme vous l'avez laissé.
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <div class="bg-emerald-50 p-8 organic-shape soft-shadow flex flex-col justify-between">
                <div>
                    <i class="fas fa-seedling text-emerald-600 text-2xl mb-4"></i>
                    <h3 class="text-emerald-900/60 font-bold uppercase text-xs tracking-widest">Catégories</h3>
                </div>
                <div class="mt-6 flex items-baseline space-x-2">
                    <span class="text-5xl font-black text-emerald-900">{{ auth()->user()->categorie->count() }}</span>
                    <span class="text-emerald-700/50 font-medium italic">espaces créés</span>
                </div>
            </div>

            <div class="bg-blue-50 p-8 organic-shape soft-shadow flex flex-col justify-between">
                <div>
                    <i class="fas fa-fingerprint text-blue-600 text-2xl mb-4"></i>
                    <h3 class="text-blue-900/60 font-bold uppercase text-xs tracking-widest">Liens sauvés</h3>
                </div>
                <div class="mt-6 flex items-baseline space-x-2">
                    <span class="text-5xl font-black text-blue-900">{{ auth()->user()->links->count() }}</span>
                    <span class="text-blue-700/50 font-medium italic">ressources</span>
                </div>
            </div>

            <div class="bg-orange-50 p-8 organic-shape soft-shadow flex flex-col justify-center items-center text-center">
                <p class="text-orange-900/40 font-bold uppercase text-xs tracking-widest mb-2 text-center w-full">Inspiration</p>
                <p class="text-orange-900 font-medium italic">"L'ordre est le plaisir de la raison."</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-8">
                <h2 class="text-2xl font-bold text-stone-900 mb-6 flex items-center">
                    <i class="fas fa-history mr-3 text-stone-300"></i> Vos derniers ajouts
                </h2>
                <div class="space-y-4">
                    @php $recentLinks = auth()->user()->links()->latest()->take(3)->get(); @endphp
                    @forelse($recentLinks as $link)
                    <div class="bg-white p-6 rounded-3xl border border-stone-100 soft-shadow flex items-center group transition hover:border-orange-200">
                        <div class="w-14 h-14 bg-stone-50 rounded-2xl flex items-center justify-center text-stone-400 group-hover:bg-orange-50 group-hover:text-orange-500 transition">
                            <i class="fas fa-paperclip text-lg"></i>
                        </div>
                        <div class="ml-6 flex-1">
                            <h4 class="font-bold text-stone-800 text-lg">{{ $link->titre }}</h4>
                            <p class="text-stone-400 text-sm italic">{{ $link->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ $link->url }}" target="_blank" class="text-stone-300 hover:text-orange-500 transition-colors p-2">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-10 bg-stone-50 rounded-3xl border-2 border-dashed border-stone-200">
                        <p class="text-stone-400">Votre collection est encore vide.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-stone-900 p-8 organic-shape text-white soft-shadow sticky top-10">
                    <h3 class="text-xl font-bold mb-6">Nouvelle pépite ?</h3>
                    <div class="space-y-4">
                        <a href="{{ route('links.create') }}" class="flex items-center justify-between w-full p-4 bg-orange-500 hover:bg-orange-400 btn-organic font-bold transition">
                            Ajouter un lien <i class="fas fa-plus-circle"></i>
                        </a>
                        <a href="{{ route('categorie.create') }}" class="flex items-center justify-between w-full p-4 bg-white/10 hover:bg-white/20 btn-organic font-bold transition">
                            Nouveau dossier <i class="fas fa-folder-plus text-white/50"></i>
                        </a>
                    </div>
                    <div class="mt-10 pt-10 border-t border-white/10">
                        <p class="text-sm text-white/40 leading-relaxed italic">
                            Odin vous aide à garder l'esprit libre en mémorisant pour vous.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>