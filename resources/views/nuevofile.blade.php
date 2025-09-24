<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/css/principal.css') }}" rel="stylesheet">



    <title>Portafolio</title>
</head>

<body>
    <header>
        <div class="titulos">
            <h1>RENE</h1>
            <h1 class="compact">HUANCA MAMANI</h1>
        </div>
        <p class="parafoTitulo">Desarrollador de páginas web, con experiencia en gestión de bases de datos,
        </p><p> conocimientooos en redes   y en la instalación de sistemas de cámaras de seguridad.</p>

    </header>
    <section class="titulos" id="proyectos">
        <h2>Proyectos</h2>
        <p>Tengo como proyectos realizados las siguientes paginas webs que realice. </p>
        <div class="linea"></div>
        <div class="contenedor-cards">
        <div class="card">
            <img src="{{ asset('assets/img/ima1.jpeg') }}" alt="Proyecto salchicha">
            <div class="contenido">
                <h3>Nombre Proyecto</h3>
                <p>se realizo este proyecto con laravel</p>
                <a href="#">Ver mas...</a>
            </div>
        </div>
        <div class="card2">
            <img src="{{ asset('assets/img/ima1.jpeg') }}" alt="Proyecto salchicha">
            <div class="contenido2">
                <h3>Nombre Proyecto</h3>
                <p>se realizo este proyecto con laravel</p>
                <a href="#">Ver mas...</a>
            </div>
        </div>
        <div class="card">
            <img src="{{ asset('assets/img/ima1.jpeg') }}" alt="Proyecto salchicha">
            <div class="contenido">
                <h3>Nombre Proyecto</h3>
                <p>se realizo este proyecto con laravel</p>
                <a href="#">Ver mas...</a>
            </div>
        </div>
        <div class="card2">
            <img src="{{ asset('assets/img/ima1.jpeg') }}" alt="Proyecto salchicha">
            <div class="contenido2">
                <h3>Nombre Proyecto</h3>
                <p>se realizo este proyecto con laravel</p>
                <a href="#">Ver mas...</a>
            </div>
        </div>
        </div>
    </section>

    <section id="contacto">
        <h2>Contacto</h2>
        <form>
            <input type="text" placeholder="Tu nombre" required />
            <input type="email" placeholder="Tu correo" required />
            <textarea placeholder="Mensaje"></textarea>
            <button type="submit">Enviar</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2025 Rene — Vigilancia institucional y excelencia visual</p>
    </footer>

</body>

</html>
