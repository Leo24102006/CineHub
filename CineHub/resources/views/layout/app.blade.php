<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineHub</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#2b0000] text-white font-[Poppins,sans-serif]">

<x-header />

<main>
    @yield('content')
</main>


<x-footer />

</body>
</html>
