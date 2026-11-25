@extends('layouts.app')

@section('title', 'Nuovo Tag — Casa & Stile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Crea un nuovo Tag</h1>
                    <p class="text-muted small mb-4">
                        Esempi per la casa: <em>Minimal</em>, <em>Nordico</em>, <em>Spazi Piccoli</em>, <em>Fai-da-te</em>, <em>Illuminazione</em>.
                    </p>

                    <form action="{{ route('tags.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nome del Tag *</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Es. Nordico"
                                class="form-control @error('name') is-invalid @enderror"
                                required
                            >
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Torna agli articoli</a>
                            <button type="submit" class="btn btn-primary">Salva tag</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection