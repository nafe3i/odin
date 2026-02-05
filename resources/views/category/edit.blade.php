<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Espace - Odin</title>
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
            background-color: #f4f7f9; /* Un bleu-gris très léger pour l'édition */
        }
        .input-organic:focus { 
            background-color: #fff;
            box-shadow: 0 10px 25px -10px rgba(79, 70, 229, 0.1);
        }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        
        <a href="{{ route('categorie.index') }}" class="mb-8 text-stone-400 hover:text-indigo-600 transition flex items-center font-medium">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Annuler et revenir
        </a>

        <div class="bg-white p-10 md:p-16 organic-card shadow-2xl shadow-stone-200 w-full max-w-2xl border border-stone-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
            
            <header class="text-center mb-12 relative">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full mb-6">
                    <i class="fas fa-pen-nib text-2xl"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-stone-900 tracking-tight">Ajuster l'Espace</h1>
                <p class="text-stone-400 mt-2 italic">Vous modifiez la catégorie de <span class="font-bold text-indigo-500">{{ $categorie->user->name }}</span></p>
            </header>

            @if($errors->any())
                <div class="mb-8 p-6 bg-rose-50 rounded-3xl border border-rose-100">
                    <div class="flex items-center text-rose-800 font-bold mb-2">
                        <i class="fas fa-wand-magic-sparkles mr-2"></i> Un petit souci à régler :
                    </div>
                    <ul class="text-rose-600 text-sm space-y-1 ml-6 list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categorie.update', $categorie->id) }}" method="POST" class="space-y-8 relative">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="name" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Nom de l'espace
                    </label>
                    <input type="text" name="name" id="name" 
                           value="{{ old('name', $categorie->name) }}" 
                           class="w-full p-5 input-organic border-2 border-transparent focus:border-indigo-200 outline-none text-lg font-medium text-stone-800"
                           required>
                </div>

                <div>
                    <label for="description" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full p-5 input-organic border-2 border-transparent focus:border-indigo-200 outline-none text-lg font-medium text-stone-800 resize-none">{{ old('description', $categorie->description) }}</textarea>
                </div>

                <div class="pt-4 flex flex-col md:flex-row gap-4">
                    <button type="submit" class="flex-1 py-5 bg-indigo-600 text-white rounded-[24px] font-bold text-lg shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:shadow-indigo-200 transition-all active:scale-95 flex items-center justify-center">
                        Enregistrer les changements <i class="fas fa-check-circle ml-3"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-12 flex items-center space-x-2 text-stone-300">
            <span class="h-px w-8 bg-stone-200"></span>
            <span class="text-xs font-bold uppercase tracking-widest">Odin Editorial Mode</span>
            <span class="h-px w-8 bg-stone-200"></span>
        </div>
    </div>

</body>
</html>