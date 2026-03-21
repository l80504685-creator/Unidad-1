<div class="card">
    <div class="card-header">
        {{ $titulo }}
    </div>
    <div class="card-body">
        {{ $contenido }}
    </div>
</div>


<div class="card h-100">
    @if(isset($imagen))
        <img src="{{$imagen  }}" class="card-img-top" alt="{{ $titulo }}">
    @endif
    <div class="card-body">
        <h5 class="card-title">{{ $titulo }}</h5>
        <p class="card-text">{{ $contenido }}</p>
        @if(isset($botonTexto) && isset($botonLink))
            <a href="{{ $botonLink }}" class="btn btn-primary">{{ $botonTexto }}</a>
        @endif
    </div>
</div>
