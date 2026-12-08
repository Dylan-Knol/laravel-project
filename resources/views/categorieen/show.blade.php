@extends('layouts.app')

@section('title', $category->naam)

@section('content')
    <h1>{{ $category->naam }}</h1>

    @forelse ($category->projects as $project)
        <article>
            <h2>
                <a href="{{ route('projecten.show', $project) }}">
                    {{ $project->naam }}
                </a>
            </h2>

            <p>{{ $project->beschrijving }}</p>
        </article>
    @empty
        <p>Deze categorie bevat nog geen projecten</p>
    @endforelse
@endsection