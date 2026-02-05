<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvel Espace - Odin</title>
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
        }
        .input-organic:focus { 
            background-color: #fff;
            box-shadow: 0 10px 20px -10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        
        <a href="{{ route('categorie.index') }}" class="mb-8 text-stone-400 hover:text-stone-900 transition flex items-center font-medium">
            <i class="fas fa-chevron-left mr-2 text-xs"></i> Retour aux catégories
        </a>

        <div class="bg-white p-10 md:p-16 organic-card shadow-2xl shadow-stone-200 w-full max-w-2xl border border-stone-100">
            
            <header class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 text-orange-600 rounded-full mb-6">
                    <i class="fas fa-feather-alt text-2xl"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-stone-900 tracking-tight">Nouvel Espace</h1>
                <p class="text-stone-400 mt-2 italic">Donnez un nom et une âme à votre dossier.</p>
            </header>

            @if($errors->any())
                <div class="mb-8 p-6 bg-rose-50 rounded-3xl border border-rose-100 flex items-start">
                    <i class="fas fa-exclamation-circle text-rose-500 mt-1 mr-4"></i>
                    <div>
                        <p class="text-rose-800 font-bold text-sm mb-1">Oups ! Quelques petits détails à revoir :</p>
                        <ul class="text-rose-600 text-sm list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('categorie.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="relative group">
                    <label for="name" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Nom de la catégorie
                    </label>
                    <input type="text" name="name" id="name" 
                           value="{{ old('name') }}" 
                           placeholder="Ex: Lectures inspirantes, Design Web..."
                           class="w-full p-5 input-organic border-2 border-transparent focus:border-orange-200 outline-none text-lg font-medium text-stone-800 placeholder:text-stone-300"
                           required>
                </div>

                <div class="relative">
                    <label for="description" class="block text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-3 ml-2">
                        Description (Optionnel)
                    </label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="De quoi s'agit-il ?"
                              class="w-full p-5 input-organic border-2 border-transparent focus:border-orange-200 outline-none text-lg font-medium text-stone-800 placeholder:text-stone-300 resize-none">{{ old('description') }}</textarea>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-5 bg-stone-900 text-white rounded-[24px] font-bold text-lg shadow-xl shadow-stone-200 hover:bg-orange-600 hover:shadow-orange-200 transition-all active:scale-95 flex items-center justify-center">
                        Créer cet espace <i class="fas fa-magic ml-3 text-orange-400"></i>
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-12 text-stone-300 text-sm font-medium tracking-wide italic">
            "Chaque grande collection commence par un premier dossier."
        </p>
    </div>

</body>
</html>