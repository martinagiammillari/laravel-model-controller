<!DOCTYPE html>
<html lang="ita">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Movies - Bootstrap</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">

    <header class="bg-dark py-5 mb-5 shadow-sm">
        <div class="container text-center">
            <h1 class="display-4 text-white fw-bold">🎬 My Movie Database</h1>
            <p class="lead text-white-50">Tutti i migliori film recuperati dal DB</p>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row g-4">
            @foreach ($movies as $movie)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-primary fw-bold">{{ $movie->title }}</h5>
                            <h6 class="card-subtitle mb-3 text-muted small italic">{{ $movie->original_title }}</h6>
                            
                            <ul class="list-unstyled mb-0">
                                <li class="small"><strong>Nazionalità:</strong> {{ $movie->nationality }}</li>
                                <li class="small"><strong>Uscita:</strong> {{ $movie->date }}</li>
                                <li class="small"><strong>Voto:</strong> 
                                    <span class="badge bg-warning text-dark">{{ $movie->vote }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <button class="btn btn-outline-primary btn-sm w-100">Dettagli</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>