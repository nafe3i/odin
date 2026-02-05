<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejoindre Odin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at bottom left, #fdfbf7, #f5f2eb);
        }
        .organic-card { border-radius: 40px; }
        .input-organic { 
            border-radius: 20px; 
            transition: all 0.3s ease;
            background-color: #f9f8f4;
        }
        .input-organic:focus { 
            background-color: #fff;
            box-shadow: 0 10px 25px -10px rgba(0,0,0,0.05);
            border-color: #e5e7eb;
        }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-6 py-12">
        
        <div class="mb-8 text-center">
            <div class="w-12 h-12 bg-orange-500 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg rotate-3">
                <i class="fas fa-plus"></i>
            </div>
            <h2 class="text-xl font-black tracking-widest text-stone-900 uppercase">Odin</h2>
        </div>

        <div class="bg-white p-10 md:p-14 organic-card shadow-2xl shadow-stone-200/50 w-full max-w-lg border border-stone-100">
            
            <header class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-stone-900 tracking-tight">Créer votre espace.</h1>
                <p class="text-stone-400 mt-2">Commencez à organiser votre univers numérique aujourd'hui.</p>
            </header>

            @if(session('success'))
                <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl text-sm flex items-center">
                    <i class="fas fa-check-circle mr-3"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-stone-400 mb-2 ml-2">Comment vous appelle-t-on ?</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" 
                               class="w-full p-4 pl-12 input-organic border-2 border-transparent outline-none font-medium text-stone-800 placeholder:text-stone-300"
                               placeholder="Votre nom" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-stone-400 mb-2 ml-2">Votre Email</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full p-4 pl-12 input-organic border-2 border-transparent outline-none font-medium text-stone-800 placeholder:text-stone-300"
                               placeholder="nom@exemple.com" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-stone-400 mb-2 ml-2">Mot de passe</label>
                        <input type="password" name="password" 
                               class="w-full p-4 input-organic border-2 border-transparent outline-none font-medium text-stone-800"
                               placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-stone-400 mb-2 ml-2">Confirmation</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full p-4 input-organic border-2 border-transparent outline-none font-medium text-stone-800"
                               placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full mt-4 py-5 bg-stone-900 text-white rounded-[24px] font-bold text-lg shadow-xl shadow-stone-200 hover:bg-orange-500 hover:shadow-orange-200 transition-all active:scale-95 flex items-center justify-center">
                    C'est parti <i class="fas fa-rocket ml-3 text-white/50 text-xs"></i>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-stone-50 text-center">
                <p class="text-stone-400 text-sm">
                    Déjà parmi nous ? 
                    <a href="{{ route('login') }}" class="text-stone-900 font-extrabold hover:text-orange-500 transition ml-1 underline underline-offset-4 decoration-stone-200">Se connecter</a>
                </p>
            </div>
        </div>

        <p class="mt-8 text-stone-300 text-[10px] font-medium italic">
            "L'essentiel est de savoir où l'on a rangé ses idées."
        </p>
    </div>

</body>
</html>