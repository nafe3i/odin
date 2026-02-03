<!DOCTYPE html>
<html>

<head>
    <title>Connexion - Odin</title>
</head>

<body>
    <h1>Connexion</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    @if($errors->has('account'))
        <div style="color: red; background: #ffe6e6; padding: 10px; border: 1px solid red;">
            {{ $errors->first('account') }}
        </div>
    @endif
    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div>
            <label>Email :</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Se connecter</button>
    </form>

    <a href="{{ route('register') }}">Pas de compte ? S'inscrire</a>
</body>

</html>