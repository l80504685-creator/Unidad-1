<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi proyecto Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="bg-primary text-white p-5 text-center">
        <h1>Mi primera página de Bootstrap</h1>
        <p>Hola!</p> 
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-3 mb-4">
                @component('_components.card')
                    @slot('titulo', 'EVND')
                    @slot('contenido', 'Entornos Virtuales y Negocios Digitales')
                    @slot('imagen', asset('assets/img/evnd.jpeg'))
                    @slot('botonTexto', 'Ver más')
                    @slot('botonLink', '#')
                @endcomponent
            </div>

            <div class="col-md-3 mb-4">
                @component('_components.card')
                    @slot('titulo', 'ASP')
                    @slot('contenido', 'Agricultura Sustentable y Protegida')
                    @slot('imagen', asset('assets/img/agri.jpg'))
                    @slot('botonTexto', 'Ver más')
                    @slot('botonLink', '#')
                @endcomponent
            </div>

            <div class="col-md-3 mb-4">
              <img src="/ejemplo-bootstrap/public/assets/img/agri.jpg" alt="">
                @component('_components.card')
                    @slot('titulo', 'OLCE')
                    @slot('contenido', 'Operaciones Logísticas y Comercio Exterior')
                   @slot('imagen', asset('assets/img/olce.jpg'))
                    @slot('botonTexto', 'Ver más')
                    @slot('botonLink', '#')
                @endcomponent
            </div>

            <div class="col-md-3 mb-4">
                @component('_components.card')
                    @slot('titulo', 'MKT')
                    @slot('contenido', 'Desarrollo de Negocios')
                    @slot('imagen', asset('assets/img/merca.jpg'))
                    @slot('botonTexto', 'Ver más')
                    @slot('botonLink', '#')
                @endcomponent
            </div>
        </div>
    </div>
</body>
</html>
