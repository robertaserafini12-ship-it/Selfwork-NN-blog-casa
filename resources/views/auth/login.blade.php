@extends('layouts.app')

@section('title', 'Registrati — Casa & Stile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Crea un account</h1>
                    <p class="text-muted small mb-4">Registrati per accedere alla creazione e gestione degli articoli.</p>

                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Conferma Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Registrati</button>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Hai già un account? <a href="{{ route('login') }}">Accedi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection