<?php
include "functions.php";

$id = $_GET["id"];
removeItem($id);

header("Location: cart.php");
?>
