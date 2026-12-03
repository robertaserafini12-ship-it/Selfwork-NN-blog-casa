@extends('layouts.app')

@section('title', 'Articoli per la Casa — Casa & Stile')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Articoli per la Casa</h1>
            <p class="text-muted mb-0">Consigli di arredo, organizzazione degli spazi e fai-da-te domestico.</p>
        </div>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Scrivi un articolo</a>
    </div>

    @if ($articles->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <p class="text-muted mb-3">Non ci sono ancora articoli per la casa pubblicati.</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary">Crea il primo articolo</a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($articles as $article)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                        @endif

                        <div class="card-body d-flex flex-column">
                            @if ($article->subtitle)
                                <span class="text-uppercase small fw-semibold text-secondary mb-1">
                                    {{ $article->subtitle }}
                                </span>
                            @endif

                            <h2 class="h5 card-title">{{ $article->title }}</h2>

                            <p class="card-text text-muted flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($article->body, 120) }}
                            </p>

                            @if ($article->tags->isNotEmpty())
                                <div class="mb-3">
                                    @foreach ($article->tags as $tag)
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border me-1 mb-1">
                                            #{{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary">
                                    Leggi
                                </a>
                                <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-secondary">
                                    Modifica
                                </a>
                                @auth
                                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Vuoi davvero eliminare questo articolo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Elimina
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection