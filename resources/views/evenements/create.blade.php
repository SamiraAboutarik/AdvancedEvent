@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Créer un événement</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oups !</strong> Veuillez corriger les erreurs ci-dessous :
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('evenements.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="theme" class="form-label">Thème</label>
            <input type="text" class="form-control" name="theme" value="{{ old('theme') }}">
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date de début</label>
            <input type="date" class="form-control" name="date_debut" value="{{ old('date_debut') }}">
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date de fin</label>
            <input type="date" class="form-control" name="date_fin" value="{{ old('date_fin') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="cout_journalier" class="form-label">Coût journalier</label>
            <input type="number" class="form-control" name="cout_journalier" value="{{ old('cout_journalier') }}">
        </div>

        <div class="mb-3">
            <label for="expert_id" class="form-label">Expert</label>
            <select class="form-select" name="expert_id">
                <option value="">-- Choisir un expert --</option>
                @foreach($experts as $expert)
                    <option value="{{ $expert->id }}" {{ old('expert_id') == $expert->id ? 'selected' : '' }}>
                        {{ $expert->nomExp }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection