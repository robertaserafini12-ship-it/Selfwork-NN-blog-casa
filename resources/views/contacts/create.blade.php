@extends('layouts.app')

@section('title', 'Contattaci — Casa & Stile')

@section('content')
    <div class="row justify-content-center g-4">
        <div class="col-12">
            <h1 class="h3 mb-1">Contattaci</h1>
            <p class="text-muted mb-0">Hai domande su arredo, collaborazioni o idee per la casa? Scrivici o seguici sui nostri canali.</p>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Inviaci un messaggio</h2>

                    <form action="{{ route('contacts.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nome *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Oggetto *</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Es. Richiesta consiglio soggiorno" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Messaggio *</label>
                            <textarea id="message" name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Invia messaggio
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="h5 mb-3">Recapiti &amp; Social</h2>
                        <p class="text-muted small mb-4">
                            Puoi scriverci direttamente via email oppure trovare ispirazioni quotidiane per la casa sulle nostre pagine social.
                        </p>

                        <div class="d-flex align-items-center p-3 bg-light rounded border mb-4">
                            <div class="fs-3 text-primary me-3">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <div class="small text-muted">Email redazione</div>
                                <a href="mailto:redazione@casaestile.local" class="fw-semibold text-decoration-none text-dark">
                                    redazione@casaestile.local
                                </a>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="small text-muted fw-semibold text-uppercase mb-3">Seguici sui social</div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="https://instagram.com" target="_blank" rel="noopener" class="btn btn-outline-dark d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-instagram fs-5"></i>
                                    <span>Instagram</span>
                                </a>

                                <a href="https://pinterest.com" target="_blank" rel="noopener" class="btn btn-outline-danger d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-pinterest fs-5"></i>
                                    <span>Pinterest</span>
                                </a>

                                <a href="https://facebook.com" target="_blank" rel="noopener" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-facebook fs-5"></i>
                                    <span>Facebook</span>
                                </a>

                                <a href="https://youtube.com" target="_blank" rel="noopener" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-youtube fs-5"></i>
                                    <span>YouTube</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-4 text-muted small">
                        <i class="bi bi-clock me-1"></i> Rispondiamo entro 24–48 ore lavorative.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection