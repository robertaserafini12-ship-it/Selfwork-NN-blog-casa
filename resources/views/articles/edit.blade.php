@extends('layouts.app')

@section('title', 'Modifica: ' . $article->title . ' — Casa & Stile')

@section('content')
    @php
        $selectedTags = old('tags', $article->tags->pluck('id')->toArray());
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-4">Modifica Articolo</h1>

                    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Titolo *</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                value="{{ old('title', $article->title) }}"
                                class="form-control @error('title') is-invalid @enderror"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="subtitle" class="form-label">Ambiente / Sottotitolo</label>
                            <input
                                type="text"
                                id="subtitle"
                                name="subtitle"
                                value="{{ old('subtitle', $article->subtitle) }}"
                                class="form-control @error('subtitle') is-invalid @enderror"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label">Contenuto *</label>
                            <textarea
                                id="body"
                                name="body"
                                rows="6"
                                class="form-control @error('body') is-invalid @enderror"
                                required
                            >{{ old('body', $article->body) }}</textarea>
                        </div>

                        @if ($article->image)
                            <div class="mb-3">
                                <div class="form-label">Immagine attuale</div>
                                <img
                                    src="{{ asset('storage/' . $article->image) }}"
                                    alt="{{ $article->title }}"
                                    class="img-thumbnail"
                                    style="max-height: 180px; object-fit: cover;"
                                >
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                {{ $article->image ? 'Sostituisci immagine' : 'Immagine dell\'articolo' }}
                            </label>
                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/*"
                                class="form-control @error('image') is-invalid @enderror"
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block mb-2">Tag associati</label>

                            @if ($tags->isEmpty())
                                <p class="text-muted small mb-0">Nessun tag disponibile.</p>
                            @else
                                <div class="row row-cols-2 row-cols-sm-3 g-2">
                                    @foreach ($tags as $tag)
                                        <div class="col">
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="tags[]"
                                                    value="{{ $tag->id }}"
                                                    id="tag_{{ $tag->id }}"
                                                    {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="tag_{{ $tag->id }}">
                                                    {{ $tag->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-secondary">Annulla</a>
                            <button type="submit" class="btn btn-primary">Salva modifiche</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection