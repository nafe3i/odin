<!DOCTYPE html>
<html>
<head>
    <title>Connexion - Odin</title>
</head>
<body>
    <h1>Connexion</h1>

    @if(session('success'))
        <div style="color: green; background: #e6ffe6; padding: 10px; border: 1px solid green; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('account'))
        <div style="color: red; background: #ffe6e6; padding: 10px; border: 1px solid red; margin: 10px 0;">
            {{ $errors->first('account') }}
        </div>
    @endif

    @if($errors->has('login'))
        <div style="color: red; background: #ffe6e6; padding: 10px; border: 1px solid red; margin: 10px 0;">
            {{ $errors->first('login') }}
        </div>
    @endif

    @if($errors->has('email'))
        <div style="color: red; background: #ffe6e6; padding: 10px; border: 1px solid red; margin: 10px 0;">
            {{ $errors->first('email') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div style="margin: 10px 0;">
            <label>Email :</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 300px; padding: 5px;">
        </div>
        <div style="margin: 10px 0;">
            <label>Mot de passe :</label><br>
            <input type="password" name="password" required style="width: 300px; padding: 5px;">
        </div>
        <button type="submit" style="padding: 10px 20px; background: #007cba; color: white; border: none;">
            Se connecter
        </button>
    </form>

    <p><a href="{{ route('register') }}">Pas de compte ? S'inscrire</a></p>
</body>
</html>
