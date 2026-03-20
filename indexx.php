<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Gestion Versement Banque</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Ajouter un versement</h2>

<form action="ajouter.php" method="POST">
    <label for="cheque">Numéro du chèque :</label>
    <input type="text" id="cheque" name="cheque" placeholder="Généré automatiquement" readonly>

    <label for="client_search">Compte client :</label>
    <input type="text" id="client_search" name="client_search" placeholder="Rechercher par nom ou ID" autocomplete="off" required>
    <input type="hidden" id="compte_id" name="compte"> <!-- pour stocker le num_compte sélectionné -->

    <div id="suggestions" style="max-height:100px; overflow:auto;"></div>

    <label for="montant">Montant :</label>
    <input type="number" name="montant" required>

    <button type="submit">Ajouter</button>
</form>

<hr>

<h2>Liste des versements</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Cheque</th>
<th>Compte</th>
<th>Montant</th>
<th>Action</th>
</tr>

<?php

$result=$conn->query("SELECT * FROM client c JOIN versement v ON C.num_compte = v.num_compte");

while($row=$result->fetch_assoc()){

echo "<tr>

<td>".$row['num_versement']."</td>
<td>".$row['num_cheque']."</td>
<td>".$row['nomclient']." (ID :".$row['num_compte'].")</td>
<td>".$row['montant']." Ar</td>

<td>

<a href='modifier.php?id=".$row['num_versement']."'>Modifier</a>

<a href='supprimer.php?id=".$row['num_versement']."'>Supprimer</a>

</td>

</tr>";

}

?>

</table>

<br>

<a href="audit.php">Voir Audit</a>

<script>
document.getElementById('client_search').addEventListener('input', function() {
    let query = this.value;
    if(query.length < 1) {
        document.getElementById('suggestions').innerHTML = '';
        return;
    }
    fetch('rechercher_client.php?q=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            let suggestions = '';
            data.forEach(client => {
                suggestions += `<div class="suggestion" data-id="${client.num_compte}" style="padding:5px; cursor:pointer;">${client.nomclient} (ID: ${client.num_compte})</div>`;
            });
            document.getElementById('suggestions').innerHTML = suggestions;

            // Ajouter l'événement click sur chaque suggestion
            document.querySelectorAll('.suggestion').forEach(el => {
                el.addEventListener('click', function() {
                    document.getElementById('client_search').value = this.textContent;
                    document.getElementById('compte_id').value = this.dataset.id;
                    document.getElementById('suggestions').innerHTML = '';
                });
            });
        });
});
</script>
</body>
</html>