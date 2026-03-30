@props(['movie'])

<div class="card h-100 shadow-sm border-0">
    <div class="card-body">
        <h5 class="card-title text-primary fw-bold">{{ $movie->title }}</h5>
        <h6 class="card-subtitle mb-3 text-muted small">{{ $movie->original_title }}</h6>
        
        <ul class="list-unstyled mb-0">
            <li class="small"><strong>Nazionalità:</strong> {{ $movie->nationality }}</li>
            <li class="small"><strong>Uscita:</strong> {{ $movie->date }}</li>
            <li class="small"><strong>Voto:</strong> 
                <span class="badge bg-warning text-dark">{{ $movie->vote }}</span>
            </li>
        </ul>
    </div>
    <div class="card-footer bg-transparent border-0 pb-3">
        <button class="btn btn-primary btn-sm w-100">Info Film</button>
    </div>
</div>