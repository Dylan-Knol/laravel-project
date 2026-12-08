@extends('layouts.app')

@section('title', $project->naam)

@section('content')
    <h1>{{ $project->naam }}</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p>{{ $project->beschrijving }}</p>
    <p>Programmeertaal: {{ $project->taal }}</p>
    <p>Niveau: {{ $project->niveau }}</p>

    <p>
        Categorie:
        <a href="{{ route('categorieen.show', $project->category) }}">
            {{ $project->category->naam }}
        </a>
    </p>

    @if ($project->afgerond)
        <p>Status: afgerond</p>
    @else
        <p>Status: nog niet afgerond</p>
    @endif

    <a href="{{ route('projecten.index') }}">
        Terug naar het overzicht
    </a>

    <a href="{{ route('projecten.edit', $project) }}">
        Project aanpassen
    </a>

    <form
        method="POST"
        action="{{ route('projecten.destroy', $project) }}"
        onsubmit="return confirm('Weet je zeker dat je dit project wilt verwijderen?')"
    >
        @csrf
        @method('DELETE')

        <button type="submit">
            Project verwijderen
        </button>
    </form>
@endsection