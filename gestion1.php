<?php 
// Pour se connecter : HOSTNAME, USERNAME, PASSWORD, DB
define('HOSTNAME', 'localhost');
define('USERNAME', 'MARCO4');
define('PASSWORD', 'television9K');
define('DB', 'gestion_materielle_informatique');

// Pour se connecter, on utilise la fonction "mysqli_connect"
$connection = mysqli_connect('localhost', 'root', '', 'gestion_materielle_informatique');

// Vérification de la connexion
if(!$connection){
    die("La connexion a échoué: " . mysqli_connect_error());
} else {
    echo "Connecté avec succès";
}  
?>