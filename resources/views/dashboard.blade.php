@extends('layouts.app')

@section('content')
<div class="text-center mt-4">
    <h3>
        Benvenuto/a {{ $user->first_name }} su Omni,<br>
        il gestionale interno di<br>
        <strong>Antichi Sapori</strong>
    </h3>
</div>
@endsection
