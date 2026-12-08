@extends('layouts.app')

@section('title', 'Project aanpassen')

@section('content')
    <h1>Project aanpassen</h1>

    <form
        method="POST"
        action="{{ route('projecten.update', $project) }}"
    >
        @csrf
        @method('PUT')

        <div>
            <label for="naam">Naam</label>

            <input
                type="text"
                id="naam"
                name="naam"
                value="{{ old('naam', $project->naam) }}"
            >

            @error('naam')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="beschrijving">Beschrijving</label>

            <textarea
                id="beschrijving"
                name="beschrijving"
            >{{ old('beschrijving', $project->beschrijving) }}</textarea>

            @error('beschrijving')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="taal">Programmeertaal</label>

            <select id="taal" name="taal">
                <option
                    value="PHP"
                    @selected(old('taal', $project->taal) === 'PHP')
                >
                    PHP
                </option>

                <option
                    value="JavaScript"
                    @selected(old('taal', $project->taal) === 'JavaScript')
                >
                    JavaScript
                </option>

                <option
                    value="C#"
                    @selected(old('taal', $project->taal) === 'C#')
                >
                    C#
                </option>
            </select>

            @error('taal')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>
                <input
                    type="checkbox"
                    name="afgerond"
                    value="1"
                    @checked(old('afgerond', $project->afgerond))
                >

                Project is afgerond
            </label>
        </div>

        <button type="submit">Wijzigingen opslaan</button>
    </form>
@endsection