<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h1>Portfolio Saya</h1>
        <nav>
            <a href="/home">Home</a> |
            <a href="/profil">Profil</a> |
            <a href="/pendidikan">Pendidikan</a> |
            <a href="/keahlian">Keahlian</a>
        </nav>
        <hr>
    </header>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>