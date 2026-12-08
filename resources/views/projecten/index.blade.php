@extends('layouts.app')

@section('title', 'Projecten')

@section('content')
    <h1>Projecten</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="/projecten/create">Project toevoegen</a>

    @forelse ($projecten as $project)
        <article>
            <h2>{{ $project->naam }}</h2>

            <p>Categorie: {{ $project->category->naam }}</p>

            <p>{{ $project->beschrijving }}</p>
            <p>Programmeertaal: {{ $project->taal }}</p>

            @if ($project->afgerond)
                <p>Status: afgerond</p>
            @else
                <p>Status: nog niet afgerond</p>
            @endif

            <a href="/projecten/{{ $project->id }}">
                Bekijk project
            </a>
        </article>
    @empty
        <p>Er zijn nog geen projecten</p>
    @endforelse
@endsection