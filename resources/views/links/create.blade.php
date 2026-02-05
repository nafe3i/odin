<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une pépite - Odin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fdfbf7; 
        }
        .organic-card { border-radius: 40px; }
        .input-organic { 
            border-radius: 20px; 
            transition: all 0.3s ease;
            background-color: #f9f8f4;
            appearance: none; /* Enlever le style par défaut du select */
        }
        .input-organic:focus { 
            background-color: #fff;
            box-shadow: 0 10px 25px -10px rgba(249, 115, 22, 0.15);
            border-color: #fed7aa;
        }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        
        <a href="{{ route('links.index') }}" class="mb-8 text-stone-400 hover:text-orange-500 transition flex items-center font-medium">
            <i class="fas fa-chevron-left mr-2 text-xs"></i> Annuler l'ajout
        </a>

        <div class="bg-white p-10 md:p-16 organic-card shadow-2xl shadow-stone-200 w-full max-w-2xl border border-stone-100">
            
            <header class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 text-orange-600 rounded-full mb-6">
                    <i class="fas fa-link text-2xl"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-stone-900 tracking-tight">Nouveau Lien</h1>
                <p class="text-stone-400 mt-2 italic">Capturez cette ressource pour ne jamais l'oublier.</p>
            </header>

            <form action="{{ route('links.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div>
                    <label for="titre" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Comment s'appelle ce lien ?
                    </label>
                    <input type="text" name="titre" id="titre" 
                           placeholder="Ex: Super tutoriel Laravel..."
                           class="w-full p-5 input-organic border-2 border-transparent outline-none text-lg font-medium text-stone-800 placeholder:text-stone-300"
                           required>
                </div>

                <div>
                    <label for="url" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        L'adresse URL
                    </label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300">
                            <i class="fas fa-globe text-sm"></i>
                        </span>
                        <input type="url" name="url" id="url" 
                               placeholder="https://example.com"
                               class="w-full p-5 pl-12 input-organic border-2 border-transparent outline-none text-lg font-medium text-stone-800 placeholder:text-stone-300"
                               required>
                    </div>
                </div>

                <div>
                    <label for="categories_id" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Dans quel espace le ranger ?
                    </label>
                    <div class="relative">
                        <select name="categories_id" id="categories_id" 
                                class="w-full p-5 input-organic border-2 border-transparent outline-none text-lg font-medium text-stone-800 cursor-pointer"
                                required>
                            <option value="" disabled selected>Choisir une catégorie...</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}">{{ $categorie->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-stone-400">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-5 bg-stone-900 text-white rounded-[24px] font-bold text-lg shadow-xl shadow-stone-200 hover:bg-orange-600 hover:shadow-orange-100 transition-all active:scale-95 flex items-center justify-center">
                        Enregistrer la pépite <i class="fas fa-bookmark ml-3 text-orange-400 text-sm"></i>
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-12 text-stone-300 text-xs font-bold uppercase tracking-[0.3em]">
            Odin / Link Storage System
        </p>
    </div>

</body>
</html>