<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.css" />
    <title>Document</title>
</head>

<body>

    <?php
    session_start();
    require 'ajouter.php';
    require "database.php";
    require "supprimer.php"; ?>
    <nav class="navbar">
        <a class="link" href="#">Todo APP</a>
    </nav>
    <form method="post">
        <div class="container_content">
            <div class="row g-3 align-items-center">
                <div>
                    <label for="nom" class="col-form-label">Nom:<span class="required">*</span></label>
                    <input type="text" id="nom" name="nom" class="form-control" autofocus>
                </div>
                <div>
                    <label for="prenom" class="col-form-label">Prenom:<span class="required">*</span></label>
                    <input type="text" id="prenom" name="prenom" class="form-control" autofocus>
                </div>
                <div>
                    <label for="email" class="col-form-label">Email:<span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" autofocus>
                </div>
                <div>
                    <label for="address" class="col-form-label">Adresse:<span class="required">*</span></label>
                    <input type="text" id="address" name="address" class="form-control" autofocus>
                </div>
                <div>
                    <input type="submit" class="btn btn-primary" name="ajouter" value="Ajouter">
                </div>
            </div>
        </div>
    </form>
    <!--AFFICHER TABLEAU-->
    <?php
    $sqlSelect = $pdo->query('SELECT * FROM items');
    $selectResult = $sqlSelect->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container">

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOM</th>
                    <th>PRENOM</th>
                    <th>EMAIL</th>
                    <th>ADRESSE</th>
                    <th class="edit">EDIT</th>

                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($selectResult as $item) {
                ?>
                    <tr>
                        <td><span class="badge rounded-pill bg-primary"><?php echo $item['id']; ?></span></td>
                        <td><?php echo htmlspecialchars($item['nom']); ?></td>
                        <td><?php echo htmlspecialchars($item['prenom']); ?></td>
                        <td><?php echo htmlspecialchars($item['email']); ?></td>
                        <td><?php echo htmlspecialchars($item['address']); ?></td>
                        <td>
                            <div class="content">
                                <!-- Formulaire pour supprimer -->
                                <form method="post" action="supprimer.php" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>" />
                                    <button type="submit" name="supprimer" class="btn btn-danger">
                                        <i class="ri-delete-bin-6-line"></i>
                                    </button>
                                </form>

                                <!-- Formulaire pour modifier -->
                                <form method="post" action="modifier.php" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>" />
                                    <button type="submit" name="update" class="btn btn-success">
                                        <i class="ri-pencil-line"></i>
                                    </button>
                                </form>
                            </div>

                        </td>
                    </tr>
                <?php
                }
                ?>


            </tbody>
        </table>
    </div>

</body>

</html>