@extends('layouts.app')
@section('title', 'Mijn profiel')
@section('content')
    <h1>{{ $profiel['naam'] }}</h1>
    <p>Opleiding: {{ $profiel['opleiding'] }}</p>
    <p>Leerjaar: {{ $profiel['leerjaar'] }}</p>
    @if ($profiel['beschikbaar'])
        <p>Beschikbaar voor een project</p>
    @else
        <p>Niet beschikbaar voor een project</p>
    @endif
@endsection
