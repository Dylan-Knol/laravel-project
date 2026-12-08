@extends('layouts.app')
@section('title', 'Aanbevolen project')
@section('content')
    <h1>Aanbevolen project</h1>
    <h2>{{ $project['naam'] }}</h2>
    <p>{{ $project['beschrijving'] }}</p>
    <p>Programmeertaal: {{ $project['taal'] }}</p>
@endsection
