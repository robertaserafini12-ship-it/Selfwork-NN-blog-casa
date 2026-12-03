@extends('layouts.app')

@section('title', $article->title . ' — Casa & Stile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    @if ($article->subtitle)
                        <div class="text-uppercase small fw-semibold text-secondary mb-2">
                            {{ $article->subtitle }}
                        </div>
                    @endif

                    <h1 class="h3 mb-3">{{ $article->title }}</h1>

                    @if ($article->tags->isNotEmpty())
                        <div class="mb-4">
                            @foreach ($article->tags as $tag)
                                <span class="badge bg-secondary me-1">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                    @endif

                    <div class="mb-4" style="white-space: pre-line;">{{ $article->body }}</div>

                    <hr>

                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">
                            &larr; Tutti gli articoli
                        </a>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-primary">
                                Modifica articolo
                            </a>
                            @auth
                                <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Vuoi davvero eliminare questo articolo?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        Elimina articolo
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection