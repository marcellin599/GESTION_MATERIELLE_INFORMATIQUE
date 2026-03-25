<?php
require "gestion1.php";

if(isset($_POST['ajout_article'])){
    $marque = $_POST['Marque'];
    $date = $_POST['date'];
    $processeur = $_POST['processeur'];
    $ram = $_POST['ram'];
    $rom = $_POST['rom'];
    $taille = $_POST['taille'];
    $detail = $_POST['detail'];

    $query = "INSERT INTO article (marque, date, processeur, ram, rom, taille, detail) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("ssssssi", $marque, $date, $processeur, $ram, $rom, $taille, $detail);

    if($stmt->execute()){
        header("Location: index.php?insert_message=Article ajouté avec succès");
    } else {
        echo "Erreur lors de l'ajout: " . $connection->error;
    }
}
?>