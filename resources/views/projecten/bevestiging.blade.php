
@extends('layouts.app')

@section('title', 'Project ontvangen')

@section('content')
    <h1>Project ontvangen</h1>

    <p>Naam: {{ $project['naam'] }}</p>

    <p>Beschrijving: {{ $project['beschrijving'] }}</p>

    <p>Programmeertaal: {{ $project['taal'] }}</p>

    <p>Niveau: {{ $project['niveau'] }}</p>

    @if ($project['afgerond'])
        <p>Status: afgerond</p>
    @else
        <p>Status: nog niet afgerond</p>
    @endif

    <a href="/projecten/create">Nog een project toevoegen</a>
@endsection
