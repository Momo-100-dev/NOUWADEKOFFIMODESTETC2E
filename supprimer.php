<?php
require_once("connectBD.php");

$id = $_GET['id'];

$delete = $data->prepare("DELETE FROM exercice WHERE id=?");
$delete->execute([$id]);

header("Location: ajouter.php");
exit();

?>