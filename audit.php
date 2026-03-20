<?php include 'config.php'; ?>

<h2>Audit des opérations</h2>

<table border="1">

<tr>
<th>Action</th>
<th>Date</th>
<th>Versement</th>
<th>Compte</th>
<th>Client</th>
<th>Ancien</th>
<th>Nouveau</th>
<th>User</th>
</tr>

<?php

$res=$conn->query("SELECT * FROM audit_versement");

while($row=$res->fetch_assoc()){

echo "<tr>

<td>".$row['type_action']."</td>
<td>".$row['date_operation']."</td>
<td>".$row['num_versement']."</td>
<td>".$row['num_compte']."</td>
<td>".$row['nomclient']."</td>
<td>".$row['montant_ancien']."</td>
<td>".$row['montant_nouv']."</td>
<td>".$row['utilisateur']."</td>

</tr>";

}

?>

</table>

<hr>

<?php

$insert=$conn->query("SELECT COUNT(*) c FROM audit_versement WHERE type_action='INSERT'")->fetch_assoc()['c'];

$update=$conn->query("SELECT COUNT(*) c FROM audit_versement WHERE type_action='UPDATE'")->fetch_assoc()['c'];

$delete=$conn->query("SELECT COUNT(*) c FROM audit_versement WHERE type_action='DELETE'")->fetch_assoc()['c'];

echo "Nombre insertions : ".$insert."<br>";
echo "Nombre modifications : ".$update."<br>";
echo "Nombre suppressions : ".$delete;

?>