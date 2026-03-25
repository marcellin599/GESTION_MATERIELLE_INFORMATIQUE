<?php
require "gestion1.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
     rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex align-items-center mb-4">
            <img src="im1.avif" alt="Logo" class="me-3" style="height: 150px;">
            <h1 class="pagehead m-0">ÉQUIPEMENTS INFORMATIQUES</h1>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>NOS CATÉGORIES</h2>

            <!-- Nouveau bouton Ajouter -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addArticleModal">
                AJOUTER
            </button>
            <?php
             if(isset($_GET['insert_message'])){
                echo "<h5>" .$_GET['insert_message']."</h5>";
             }
            ?>
        </div>

        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Marque</th>
                    <th>Date</th>
                    <th>Processeur</th>
                    <th>RAM</th>
                    <th>ROM</th>
                    <th>Taille</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $query = "SELECT * FROM article";
                $result = mysqli_query($connection, $query);
                if ($result) {
                    while ($rows = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo($rows['id']) ?> </td>
                    <td><?php echo($rows['marque']) ?> </td>
                    <td><?php echo($rows['date']) ?> </td>
                    <td><?php echo($rows['processeur']) ?> </td>
                    <td><?php echo($rows['ram']) ?> </td>
                    <td><?php echo($rows['rom']) ?> </td>
                    <td><?php echo($rows['taille']) ?> </td>
                    <td>
                        <a class="btn btn-primary" href="update_data1.php?id=<?php echo $rows['id']; ?>">Modifier</a>
                        <a class="btn btn-danger" href="delete1_data.php?id=<?php echo $rows['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">Supprimer</a>
                    </td>
                </tr>
            <?php
                    }
                } else {
                    die("La requête a échoué");
                }
            ?>
            </tbody>
        </table>

        <!-- Nouveau Modal pour ajouter un article -->
        <div class="modal fade" id="addArticleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addArticleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="addArticleModalLabel">Ajouter un article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="add.php" method="post">
                            <div class="form-group mb-3">
                                <label for="Marque">Marque</label>
                                <input type="text" id="Marque" name="Marque" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="date">Date</label>
                                <input type="date" id="date" name="date" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="processeur">Processeur</label>
                                <input type="text" id="processeur" name="processeur" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="ram">RAM</label>
                                <input type="text" id="ram" name="ram" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="rom">ROM</label>
                                <input type="text" id="rom" name="rom" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="taille">Taille</label>
                                <input type="text" id="taille" name="taille" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="detail">Detail</label>
                                <select class="form-select" aria-label="Default select example" name="detail" id="detail" required>
                                    <option value="" selected>Sélectionnez vos préférences en fonction du coût</option>
                                    <?php
                                        $requete_detail = "SELECT * FROM detail";
                                        $query_result = mysqli_query($connection, $requete_detail);

                                        if ($query_result) {
                                            while ($detail = mysqli_fetch_assoc($query_result)) {
                                                echo "<option value='{$detail['id']}'>{$detail['prix']}</option>";
                                            }
                                        } else {
                                            die("Query Failed: " . mysqli_error($connection));
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                <input type="submit" class="btn btn-primary" value="Ajouter" name="ajout_article">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
     integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
     crossorigin="anonymous"></script>
    <title>GESTION DES ÉQUIPEMENTS INFORMATIQUES</title>
</html>
