<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/js/app.js', 'resources/css/app.css', 'resources/css/style.css'])
    <title>Supergames</title>
</head>

<body>
    
    <x-navbar />

    <div class="min-vh-100">
        {{$slot}}
    </div>
    <x-footer />
</body>
</html>