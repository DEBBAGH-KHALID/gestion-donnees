<?php
require_once "database.php";
$id = (int) $_POST['id'];
$sqlState = $pdo->prepare('SELECT * FROM items WHERE id = ?');
$sqlState->execute([$id]);
$item = $sqlState->fetch(PDO::FETCH_OBJ);

if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $id = $_POST['id'];
    if(!empty($id) && !empty($nom) && !empty($prenom)  && !empty($email) && !empty($address)){
        $sqledit = $pdo->prepare('UPDATE items SET nom = ?, prenom = ?, email = ?, address = ? WHERE id = ? ');
        $result = $sqledit->execute([$nom,$prenom,$email,$address,$id]);
        if($result == true){
            header('location:index.php');
            exit();
        }
    }else{
        ?>
        <div class="alert alert-danger"  role="alert" >
            The <span class="fw-bolder">title</span> required !!!
        </div>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Item</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css" />
</head>

<body>
    <nav class="navbar">
        <a class="link" href="index.php">Todo APP</a>
    </nav>
    <a class="link home" href="index.php"><i class="ri-home-2-fill"></i>Home</a>
    <div class="container mt-5">
        <form method="post">
            <div class="mb-3">
                <input type="hidden" id="id" name="id" class="form-control"
                    value="<?php echo htmlspecialchars($item->id); ?>">
                <label for="nom" class="form-label">Nom:<span class="text-danger">*</span></label>
                <input type="text" id="nom" name="nom" class="form-control"
                    value="<?php echo htmlspecialchars($item->nom); ?>">

                <label for="prenom" class="form-label">Prenom:<span class="text-danger">*</span></label>
                <input type="text" id="prenom" name="prenom" class="form-control"
                    value="<?php echo htmlspecialchars($item->prenom); ?>">

                <label for="email" class="form-label">Email:<span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" class="form-control"
                    value="<?php echo htmlspecialchars($item->email); ?>">

                <label for="address" class="form-label">Adresse:<span class="text-danger">*</span></label>
                <input type="text" id="address" name="address" class="form-control"
                    value="<?php echo htmlspecialchars($item->address); ?>">
            </div>
            <input type="submit" class="btn btn-primary" name="modifier" value="Modifier">
        </form>
    </div>
</body>

</html>