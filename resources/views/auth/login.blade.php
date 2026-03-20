@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        {{-- Card con bordo nero + hover --}}
        <div class="card omni-zoom omni-card" style="border: 2px solid #000; border-radius: 12px;">
            <div class="card-body p-4">
                <h4 class="mb-3">Accedi</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.perform') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" required value="{{ old('email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input name="password" type="password" class="form-control" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-dark" type="submit">Login</button>
                        <a class="btn btn-outline-dark" href="{{ route('register.show') }}">Registrati</a>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection
