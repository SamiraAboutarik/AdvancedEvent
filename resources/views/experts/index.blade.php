@extends('layouts.app')

@section('content')

<h2 class="mb-4">Liste des Experts</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Téléphone</th>
<th>Spécialité</th>
<th>Email</th>
</tr>

</thead>

<tbody>

@foreach($experts as $expert)

<tr>

<td>{{ $expert->id }}</td>
<td>{{ $expert->nomExp }}</td>
<td>{{ $expert->prenomExp }}</td>
<td>{{ $expert->telExp }}</td>
<td>{{ $expert->specialiteExp }}</td>
<td>{{ $expert->emailExp }}</td>

</tr>

@endforeach

</tbody>

</table>

@endsection