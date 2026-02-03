<!DOCTYPE html>
<html>
<head>
    <title>Inscription - Odin</title>
</head>
<body>
    <h1>Inscription</h1>

    @if(session('success'))
        <div style="color: green; background: #e6ffe6; padding: 10px; border: 1px solid green; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="color: red; background: #ffe6e6; padding: 10px; border: 1px solid red; margin: 10px 0;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div style="margin: 10px 0;">
            <label>Nom :</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required style="width: 300px; padding: 5px;">
        </div>
        <div style="margin: 10px 0;">
            <label>Email :</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 300px; padding: 5px;">
        </div>
        <div style="margin: 10px 0;">
            <label>Mot de passe :</label><br>
            <input type="password" name="password" required style="width: 300px; padding: 5px;">
        </div>
        <div style="margin: 10px 0;">
            <label>Confirmer mot de passe :</label><br>
            <input type="password" name="password_confirmation" required style="width: 300px; padding: 5px;">
        </div>
        <button type="submit" style="padding: 10px 20px; background: #007cba; color: white; border: none;">
            S'inscrire
        </button>
    </form>

    <p><a href="{{ route('login') }}">Déjà un compte ? Se connecter</a></p>
    
</body>
</html>
