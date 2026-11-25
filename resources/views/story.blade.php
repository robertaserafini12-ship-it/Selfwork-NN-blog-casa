@extends('layouts.app')

@section('title', 'La nostra storia — Casa & Stile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="row g-0 align-items-stretch">
                    <div class="col-md-5">
                        <img
                            src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80"
                            alt="Paesaggio calmo sul lago al tramonto"
                            class="img-fluid w-100 h-100"
                            style="min-height: 300px; object-fit: cover;"
                        >
                    </div>
                    <div class="col-md-7 d-flex align-items-center">
                        <div class="card-body p-4 p-lg-5">
                            <span class="badge text-bg-light border mb-2">La storia di Casa &amp; Stile</span>
                            <h1 class="h3 fw-bold mb-3">Come nasce Casa &amp; Stile: dai mobili del 1970 alla casa di oggi</h1>

                            <p class="text-muted">
                                Casa &amp; Stile nasce con l'idea di raccogliere ispirazioni, consigli pratici e storie legate al vivere gli spazi domestici. Il nostro viaggio ideale parte dagli anni '70, un decennio in cui i mobili hanno rotto con le rigidità del passato per abbracciare legni caldi, sedute accoglienti, forme più libere e una casa pensata per essere vissuta davvero ogni giorno.
                            </p>

                            <p class="text-muted">
                                Negli anni Ottanta e Novanta l'arredo ha alternato volumi più costruiti e soluzioni componibili funzionali, fino ad arrivare alla sensibilità contemporanea: oggi tornano a farsi notare i materiali naturali, le superfici calde, i dettagli artigianali e quell'equilibrio tra estetica e praticità che rende una stanza familiare.
                            </p>

                            <p class="text-muted mb-4">
                                In questo blog trovi articoli dedicati a sedie, tavolini, letti e soluzioni d'arredo per accompagnarti nella scelta dei pezzi giusti per ogni ambiente.
                            </p>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('articles.index') }}" class="btn btn-primary">Vai agli Articoli Casa</a>
                                <a href="{{ route('contacts.create') }}" class="btn btn-outline-primary">Contatta la redazione</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection