@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier un événement</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oups !</strong> Veuillez corriger les erreurs :
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('evenements.update', $evenement->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Thème</label>
            <input type="text" class="form-control" name="theme"
                value="{{ old('theme', $evenement->theme) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Date début</label>
            <input type="date" class="form-control" name="date_debut"
                value="{{ old('date_debut', $evenement->date_debut) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Date fin</label>
            <input type="date" class="form-control" name="date_fin"
                value="{{ old('date_fin', $evenement->date_fin) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description">
                {{ old('description', $evenement->description) }}
            </textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Coût journalier</label>
            <input type="number" class="form-control" name="cout_journalier"
                value="{{ old('cout_journalier', $evenement->cout_journalier) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Expert</label>
            <select class="form-select" name="expert_id">

                @foreach($experts as $expert)
                    <option value="{{ $expert->id }}"
                        {{ $evenement->expert_id == $expert->id ? 'selected' : '' }}>
                        {{ $expert->nomExp }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('evenements.index') }}" class="btn btn-secondary">Retour</a>

    </form>
</div>
@endsection