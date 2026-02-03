<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Odin</title>
</head>
<body>
    <h1>Tableau de bord - Odin</h1>

    @if(session('success'))
        <div style="color: green; background: #e6ffe6; padding: 10px; border: 1px solid green; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <p>Bienvenue, <strong>{{ auth()->user()->name }}</strong> !</p>
    <p>Email : {{ auth()->user()->email }}</p>

    <div style="margin: 20px 0;">
        <h3>Actions disponibles :</h3>
        <ul>
            <li>Gestion des catégories (à venir)</li>
            <li>Gestion des liens (à venir)</li>
            <li>Système de tags (à venir)</li>
        </ul>
    </div>

    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" style="padding: 10px 20px; background: #dc3545; color: white; border: none;">
            Se déconnecter
        </button>
    </form>
</body>
</html>
