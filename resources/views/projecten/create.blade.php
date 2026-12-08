@extends('layouts.app')

@section('title', 'Project toevoegen')

@section('content')

    <h1>Project toevoegen</h1>

    <form method="POST" action="/projecten">
        @csrf

        <div>
            <label for="naam">Naam</label>

            <input
                type="text"
                id="naam"
                name="naam"
                value="{{ old('naam') }}"
                required
                minlength="3"
                maxlength="100"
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
                required
                minlength="10"
                maxlength="1000"
            >{{ old('beschrijving') }}</textarea>

            @error('beschrijving')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="taal">Programmeertaal</label>

            <select id="taal" name="taal" required>
                <option value="">Kies een programmeertaal</option>

                <option value="PHP"
                    @selected(old('taal') === 'PHP')>
                    PHP
                </option>

                <option value="JavaScript"
                    @selected(old('taal') === 'JavaScript')>
                    JavaScript
                </option>

                <option value="C#"
                    @selected(old('taal') === 'C#')>
                    C#
                </option>
            </select>

            @error('taal')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="niveau">Niveau</label>

            <select id="niveau" name="niveau" required>
                <option value="">Kies een niveau</option>

                <option value="beginner"
                    @selected(old('niveau') === 'beginner')>
                    Beginner
                </option>

                <option value="gemiddeld"
                    @selected(old('niveau') === 'gemiddeld')>
                    Gemiddeld
                </option>

                <option value="gevorderd"
                    @selected(old('niveau') === 'gevorderd')>
                    Gevorderd
                </option>
            </select>

            @error('niveau')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id">Categorie</label>

            <select id="category_id" name="category_id">
                <option value="">Kies een categorie</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)
                    >
                        {{ $category->naam }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>
                <input
                    type="checkbox"
                    name="afgerond"
                    value="1"
                    @checked(old('afgerond'))
                >
                Project is afgerond
            </label>
        </div>

        <button type="submit">Project toevoegen</button>

    </form>
@endsection