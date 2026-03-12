@extends('layouts.app')

@section('content')

<h2>Liste des Participants</h2>

<table class="table table-striped">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Sexe</th>
<th>Téléphone</th>
<th>Email</th>
</tr>

</thead>

<tbody>

@foreach($participants as $p)

<tr>

<td>{{ $p->id }}</td>
<td>{{ $p->nomPart }}</td>
<td>{{ $p->prenomPart }}</td>
<td>{{ $p->sexePart }}</td>
<td>{{ $p->telPart }}</td>
<td>{{ $p->emailPart }}</td>

</tr>

@endforeach

</tbody>

</table>

@endsection