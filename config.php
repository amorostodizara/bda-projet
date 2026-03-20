<?php

$conn = new mysqli("localhost","root","","banque");

if($conn->connect_error){
die("Erreur connexion");
}

?>