@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">

        {{-- Card con bordo nero + hover --}}
        <div class="card omni-zoom omni-card" style="border: 2px solid #000; border-radius: 12px;">
            <div class="card-body p-4">

                <h4 class="mb-3">Richiesta di registrazione</h4>
                <p class="text-muted">Compila i campi: un amministratore valuterà la tua richiesta.</p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Nome</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        </div>

                        <div class="mb-3 col-md-6">
                            <label class="form-label">Cognome</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3 col-md-6">
                            <label class="form-label">Conferma Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <button class="btn btn-dark" type="submit">Invia richiesta</button>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection
