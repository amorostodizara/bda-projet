<?php
include 'config.php';

$compte=$_POST['compte'];
$montant=$_POST['montant'];

$conn->query("INSERT INTO versement(num_compte,montant)
VALUES('$compte','$montant')");

header("Location:index.php");
?>