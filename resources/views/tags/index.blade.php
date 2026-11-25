@extends('layouts.app')

@section('title', 'Elenco Tag — Casa & Stile')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Tag della Casa</h1>
        <a href="{{ route('tags.create') }}" class="btn btn-primary">+ Nuovo tag</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if ($tags->isEmpty())
                <p class="text-muted mb-0">Nessun tag creato ancora.</p>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <span class="badge bg-light text-dark border fs-6 fw-normal px-3 py-2">
                            #{{ $tag->name }}
                            <span class="text-muted ms-1">({{ $tag->articles_count }})</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection