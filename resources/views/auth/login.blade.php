<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Odin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #fdfbf7, #f5f2eb);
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

    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        
        <div class="mb-10 text-center">
            <div class="w-16 h-16 bg-stone-900 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-xl">
                <span class="text-2xl font-bold">O</span>
            </div>
            <h2 class="text-2xl font-black tracking-tight text-stone-900 uppercase">Odin</h2>
        </div>

        <div class="bg-white p-10 md:p-14 organic-card shadow-2xl shadow-stone-200/50 w-full max-w-md border border-stone-100">
            
            <header class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-stone-900 tracking-tight italic">Bienvenue chez vous.</h1>
                <p class="text-stone-400 mt-2">Connectez-vous pour retrouver vos pépites.</p>
            </header>

            @if(session('success') || $errors->any())
                <div class="mb-8 p-5 rounded-3xl text-sm font-medium border
                    {{ session('success') ? 'bg-emerald-50 border-emerald-100 text-emerald-700' : 'bg-rose-50 border-rose-100 text-rose-700' }}">
                    <div class="flex items-center">
                        <i class="fas {{ session('success') ? 'fa-check-circle' : 'fa-exclamation-circle' }} mr-3"></i>
                        <span>
                            {{ session('success') ?? ($errors->first('account') ?: ($errors->first('login') ?: $errors->first('email'))) }}
                        </span>
                    </div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-stone-400 mb-2 ml-2">Email</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full p-4 pl-12 input-organic border-2 border-transparent outline-none font-medium text-stone-800"
                               placeholder="votre@email.com" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-stone-400 mb-2 ml-2">Mot de passe</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300">
                            <i class="fas fa-lock text-sm"></i>
                        </span>
                        <input type="password" name="password" 
                               class="w-full p-4 pl-12 input-organic border-2 border-transparent outline-none font-medium text-stone-800"
                               placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-stone-900 text-white rounded-[20px] font-bold text-lg shadow-xl shadow-stone-200 hover:bg-orange-500 transition-all active:scale-95 flex items-center justify-center">
                    Ouvrir les portes <i class="fas fa-key ml-3 text-white/50 text-xs"></i>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-stone-50 text-center">
                <p class="text-stone-400 text-sm">
                    Pas encore de compte ? 
                    <a href="{{ route('register') }}" class="text-stone-900 font-extrabold hover:text-orange-500 transition ml-1">S'inscrire</a>
                </p>
            </div>
        </div>

        <footer class="mt-12 text-stone-300 text-[10px] font-black uppercase tracking-[0.4em]">
            Secured / Odin Digital Storage
        </footer>
    </div>

</body>
</html>