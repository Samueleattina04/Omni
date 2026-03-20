@extends('layouts.app')

@section('content')
<div class="card omni-zoom">
    <div class="card-body">
        <h4 class="mb-3">Richieste di registrazione</h4>

        @if ($pendingUsers->isEmpty())
            <div class="alert alert-info">Nessuna richiesta in attesa.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Cognome</th>
                            <th>Email</th>
                            <th>Data richiesta</th>
                            <th class="text-end">Azione</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingUsers as $u)
                            <tr>
                                <td>{{ $u->first_name }}</td>
                                <td>{{ $u->last_name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.requests.approve', $u) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-success">Accetta</button> {{-- bottone verde --}}
                                    </form>
                                    <form method="POST" action="{{ route('admin.requests.reject', $u) }}" class="d-inline ms-2">
                                        @csrf
                                        <button class="btn btn-danger">Rifiuta</button> {{-- bottone rosso --}}
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
