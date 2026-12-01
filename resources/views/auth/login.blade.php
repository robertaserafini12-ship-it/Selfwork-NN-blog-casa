@extends('layouts.app')

@section('title', 'Accedi — Casa & Stile')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Accedi</h1>
                    <p class="text-muted small mb-4">Inserisci le tue credenziali per gestire articoli e tag.</p>

                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" id="remember" name="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">Ricordami</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Accedi</button>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Non hai ancora un account? <a href="{{ route('register') }}">Registrati</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection