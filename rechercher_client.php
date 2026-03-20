<?php
include 'config.php'; // votre fichier de connexion $conn

$q = isset($_GET['q']) ? $_GET['q'] : '';

$stmt = $conn->prepare("SELECT num_compte, nomclient FROM client WHERE LOWER(nomclient) = LOWER(?) OR num_compte = ?");
$stmt->bind_param("ss", $q, $q);
$stmt->execute();
$result = $stmt->get_result();

$clients = [];
while($row = $result->fetch_assoc()){
    $clients[] = $row;
}

header('Content-Type: application/json');
echo json_encode($clients);
?>