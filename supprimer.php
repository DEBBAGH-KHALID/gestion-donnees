  <?php
  require 'database.php';
                if (isset($_POST['supprimer'])) {
                    $sqlDelete = $pdo->prepare('DELETE FROM items WHERE id = ?');
                    $deleteResult = $sqlDelete->execute([$_POST['id']]);

                    header('location:index.php');
                    exit();
                }
                ?>