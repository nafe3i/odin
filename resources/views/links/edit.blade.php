<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la pépite - Odin</title>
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
            background-color: #f4f7f9;
            appearance: none;
        }
        .input-organic:focus { 
            background-color: #fff;
            box-shadow: 0 10px 25px -10px rgba(79, 70, 229, 0.15);
            border-color: #e0e7ff;
        }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        
        <a href="{{ route('links.index') }}" class="mb-8 text-stone-400 hover:text-indigo-600 transition flex items-center font-medium">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Annuler les changements
        </a>

        <div class="bg-white p-10 md:p-16 organic-card shadow-2xl shadow-stone-200 w-full max-w-2xl border border-stone-100 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-indigo-500"></div>
            
            <header class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full mb-6">
                    <i class="fas fa-edit text-2xl"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-stone-900 tracking-tight">Ajuster le lien</h1>
                <p class="text-stone-400 mt-2 italic">Perfectionnez les détails de votre ressource.</p>
            </header>

            @if($errors->any())
                <div class="mb-8 p-6 bg-rose-50 rounded-3xl border border-rose-100 flex items-start">
                    <i class="fas fa-magic text-rose-400 mt-1 mr-4"></i>
                    <div>
                        <p class="text-rose-800 font-bold text-sm">Il y a un petit souci :</p>
                        <ul class="text-rose-600 text-xs list-disc list-inside mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('links.update', $link->id) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="titre" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Titre du lien
                    </label>
                    <input type="text" name="titre" id="titre" 
                           value="{{ old('titre', $link->titre) }}" 
                           class="w-full p-5 input-organic border-2 border-transparent outline-none text-lg font-medium text-stone-800 focus:border-indigo-200"
                           required>
                </div>

                <div>
                    <label for="url" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Adresse URL
                    </label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300">
                            <i class="fas fa-link text-sm"></i>
                        </span>
                        <input type="url" name="url" id="url" 
                               value="{{ old('url', $link->url) }}" 
                               class="w-full p-5 pl-12 input-organic border-2 border-transparent outline-none text-lg font-medium text-stone-800 focus:border-indigo-200"
                               required>
                    </div>
                </div>

                <div>
                    <label for="categories_id" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Changer de dossier
                    </label>
                    <div class="relative">
                        <select name="categories_id" id="categories_id" 
                                class="w-full p-5 input-organic border-2 border-transparent outline-none text-lg font-medium text-stone-800 cursor-pointer focus:border-indigo-200"
                                required>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" 
                                    {{ $link->categories_id == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-stone-400">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-5 bg-indigo-600 text-white rounded-[24px] font-bold text-lg shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95 flex items-center justify-center">
                        Mettre à jour la pépite <i class="fas fa-check-circle ml-3"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-12 text-stone-300 text-xs font-bold uppercase tracking-[0.3em] flex items-center">
            <span class="h-1 w-1 bg-stone-200 rounded-full mr-2"></span>
            Mode Édition / Odin
            <span class="h-1 w-1 bg-stone-200 rounded-full ml-2">