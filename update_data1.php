<?php
require "gestion1.php";

if(isset($_POST['update_article'])){
    $id = $_POST['id'];
    $marque = $_POST['Marque'];
    $date = $_POST['date'];
    $processeur = $_POST['processeur'];
    $ram = $_POST['ram'];
    $rom = $_POST['rom'];
    $taille = $_POST['taille'];
    $detail = $_POST['detail'];

    $query = "UPDATE article SET marque=?, date=?, processeur=?, ram=?, rom=?, taille=?, detail=? WHERE id=?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("ssssssii", $marque, $date, $processeur, $ram, $rom, $taille, $detail, $id);

    if($stmt->execute()){
        header("Location: index.php?update_message=Article mis à jour avec succès");
        exit();
    } else {
        echo "Erreur lors de la mise à jour: " . $stmt->error;
    }
} else {
    $id = $_GET['id'];
    $query = "SELECT * FROM article WHERE id=?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <title>Modifier un article</title>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex align-items-center mb-4">
            <img src="im2.avif" alt="Logo" class="me-3" style="height: 150px;">
            <h1 class="pagehead m-0">Modifier un article</h1>
        </div>
        
        <form action="update_data1.php" method="post">
            <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
            <div class="form-group mb-3">
                <label for="Marque">Marque</label>
                <input type="text" id="Marque" name="Marque" class="form-control" value="<?php echo $article['marque']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" class="form-control" value="<?php echo $article['date']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="processeur">Processeur</label>
                <input type="text" id="processeur" name="processeur" class="form-control" value="<?php echo $article['processeur']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="ram">RAM</label>
                <input type="text" id="ram" name="ram" class="form-control" value="<?php echo $article['ram']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="rom">ROM</label>
                <input type="text" id="rom" name="rom" class="form-control" value="<?php echo $article['rom']; ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="taille">Taille</label>
                <input type="text" id="taille" name="taille" class="form-control" value="<?php echo $article['taille']; ?>" required>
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
                                $selected = $article['detail'] == $detail['id'] ? 'selected' : '';
                                echo "<option value='{$detail['id']}' {$selected}>{$detail['prix']}</option>";
                            }
                        } else {
                            die("Query Failed: " . mysqli_error($connection));
                        }
                    ?>
                </select>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" onclick="window.location='index.php';">Fermer</button>
                <input type="submit" class="btn btn-primary" value="Modifier" name="update_article">
            </div>
        </form>
    </div>
</body>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
     integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
     crossorigin="anonymous"></script>
</html>
