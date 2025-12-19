<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Supergames</title>
</head>

<body>
    <div>
        <h1>Un utente ha chiesto di lavorare con noi</h1>
        <h2>Ecco i suoi dati:</h2>

        <p><strong>Nome:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>

        <p>Se vuoi renderlo revisor, clicca qui:</p>

        <a href="{{ route('make.revisor', ['user' => $user]) }}">
            Rendi revisor
        </a>
    </div>
</body>
</html>
