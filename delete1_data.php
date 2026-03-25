<?php
require "gestion1.php";

if(isset($_GET['id'])) {

    $id = $_GET['id'];
    $query = "delete from `article` where id = {$id}";

    $result = mysqli_query($connection, $query);

    if($result) {
        header('Location: index.php?insert_message= Donnée supprimée avec succès !');
    } else {
        die("La requête a échoué: " . mysqli_error($connection));
    }
}
?>