<?php
include 'config.php';

$id=$_GET['id'];

$res=$conn->query("SELECT * FROM versement WHERE num_versement=$id");
$data=$res->fetch_assoc();

if(isset($_POST['update'])){

$montant=$_POST['montant'];

$conn->query("UPDATE versement SET montant='$montant'
WHERE num_versement=$id");

header("Location:index.php");

}

?>

<form method="POST">

Montant
<input type="number" name="montant" value="<?php echo $data['montant'];?>">

<button name="update">Modifier</button>

</form>