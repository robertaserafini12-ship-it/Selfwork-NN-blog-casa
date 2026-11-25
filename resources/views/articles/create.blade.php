@extends('layouts.app')

@section('title', 'Nuovo Articolo — Casa & Stile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h3 mb-1">Nuovo Articolo per la Casa</h1>
            <p class="text-muted mb-4">Pubblica una nuova guida o idea di arredo e associa i relativi tag.</p>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Titolo *</label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="subtitle" class="form-label">Ambiente / Sottotitolo</label>
                            <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle') }}" placeholder="Es. Soggiorno, Cucina, Organizzazione" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label">Contenuto *</label>
                            <textarea id="body" name="body" rows="6" class="form-control" required>{{ old('body') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Immagine dell'articolo</label>
                            <input type="file" id="image" name="image" accept="image/*" class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block">Tag associati</label>
                            @if ($tags->isEmpty())
                                <p class="text-muted small mb-0">
                                    Nessun tag disponibile. <a href="{{ route('tags.create') }}">Creane uno prima</a>.
                                </p>
                            @else
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach ($tags as $tag)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tag-{{ $tag->id }}">
                                                #{{ $tag->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Annulla</a>
                            <button type="submit" class="btn btn-primary">Pubblica articolo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection