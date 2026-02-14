
   <?php
    # AJOUTER LES DONNEES DANS DATABASE
    require_once 'database.php';
    if (isset($_POST['ajouter'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $address = htmlspecialchars($_POST['address']);

        if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($address)) {
            $sqlstate = $pdo->prepare('INSERT INTO items VALUES(null,?,?,?,?)');
            $result = $sqlstate->execute([$nom,$prenom,$email,$address]);
            if ($result == true) {
                $_SESSION['message'] = "Les donnees enregistré avec succès !!";
                $_SESSION['message_type'] = "success";
                header("Location:index.php");
                exit();
            }
        } else {
            $_SESSION['message'] = "Attention reequired field!!";
            $_SESSION['message_type'] = "danger";
            header("Location: index.php");
            exit();
        }
    }
    ?>
     <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?>" role="alert">
            <?php
            echo $_SESSION['message'];
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        </div>
    <?php endif; ?>