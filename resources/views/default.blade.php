<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        .box{
            width: 100%;
            height: 30px;
            border: 1px solid black;
            position: relative;
            border-radius: 8px;
        }
        .progress{
            width:50%;
            height: 100%;
            top:0;
            left:0;
            bottom: 0;
            background-color: darkseagreen;
            border-radius:8px 0 0 8px;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href='/'>Welcome</a></br></li>
            <li><a href='/bonjour'>Bonjour</a></br></li>
            <li><a href='/contact'>Contact</a></br></li>
            <li><a href='/test'>test</a></br></li>
            <li><a href='/vehicules'>Vehicules</a><br/></li>
            <li><a href='/parkings'>Parkings</a><br></li>
            <li><a href='/formulaire_registre'>Registre</a></li>
        </ul>
    </nav>
    @yield('contenu')
</body>
</html>