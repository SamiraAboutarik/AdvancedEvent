@extends('layouts.app')

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
        <div class="d-flex justify-content-between mb-3">
            <h2>Liste des événements</h2>

            <a href="{{ route('evenements.create') }}" class="btn btn-success">
                Ajouter un événement
            </a>
        </div>
    <div class="mb-3">
                <form method="GET" action="{{ route('evenements.index') }}" class="mb-3">

            <label class="form-label">Filtrer par expert</label>

            <div class="d-flex">
                <select name="expert_id" class="form-select me-2">
                    <option value="">Tous les experts</option>

                    @foreach($experts as $expert)
                        <option value="{{ $expert->id }}"
                        {{ request('expert_id') == $expert->id ? 'selected' : '' }}>
                            {{ $expert->nomExp }}
                        </option>
                    @endforeach

                </select>

                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>

        </form>
    </div>

    <table class="table table-bordered" id="evenementsTable">
        <thead>
            <tr>
                <th>Thème</th>
                <th>Date Debut</th>
                <th>Date Fin</th>
                <th>Description</th>
                <th>Coût/jour</th>
                <th>Expert</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evenements as $evenement)
            <tr>
                <td>{{ $evenement->theme }}</td>
                <td>{{ $evenement->date_debut }}</td>
                <td>{{ $evenement->date_fin }}</td>
                <td>{{ $evenement->description }}</td>
                <td>{{ $evenement->cout_journalier }}</td>
                <td>{{ $evenement->expert->nomExp ?? '' }}</td>
                <td>
                    <a href="{{ route('evenements.edit', $evenement->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('evenements.destroy', $evenement->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Voulez-vous vraiment supprimer ?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
