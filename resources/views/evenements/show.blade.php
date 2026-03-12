<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de l'événement</title>
</head>
<body>

<h2>Détails de l'événement : {{ $evenement->id }}</h2>

<table border="1" cellpadding="8">
    <tr><th>Thème</th>          <td>{{ $evenement->theme }}</td></tr>
    <tr><th>Date début</th>     <td>{{ $evenement->date_debut }}</td></tr>
    <tr><th>Date fin</th>       <td>{{ $evenement->date_fin }}</td></tr>
    <tr><th>Description</th>    <td>{{ $evenement->description }}</td></tr>
    <tr><th>Coût journalier</th><td>{{ $evenement->cout_journalier }}</td></tr>
    <tr><th>Expert</th>
        <td>{{ $evenement->expert->prenomExp }} {{ $evenement->expert->nomExp }}</td>
    </tr>
</table>

<h3>Liste des ateliers assurées :</h3>
<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Nom de l'atelier</th>
            <th>Description de l'atelier</th>
        </tr>
    </thead>
    <tbody>
        @foreach($evenement->ateliers as $atelier)
        <tr>
            <td>{{ $atelier->nomAtelier }}</td>
            <td>{{ $atelier->descriptionAtelier }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('evenements.index') }}">retour</a>

</body>
</html>