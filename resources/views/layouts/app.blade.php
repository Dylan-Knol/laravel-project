<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 
<title>@yield('title')</title>
</head>
<body>
<header>
<nav>
<a href="/">Home</a>
<a href="/profiel">Profiel</a>
<a href="/projecten">Projecten</a>
</nav>
</header>
 
<main>
@yield('content')
</main>
 
<footer>
<p>Gemaakt tijdens de lessen Laravel</p>
</footer>
</body>
</html>