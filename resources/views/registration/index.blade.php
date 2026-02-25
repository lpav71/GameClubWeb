@extends('layouts.empty')

@section('content')
<registration club_id="{{ $club_id }}" email="{{ $email }}" idUser="{{ $idUser }}"></registration>
@endsection
