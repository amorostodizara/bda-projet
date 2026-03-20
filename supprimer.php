<?php

include 'config.php';

$id=$_GET['id'];

$conn->query("DELETE FROM versement WHERE num_versement=$id");

header("Location:index.php");

?>