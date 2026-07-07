<?php
session_start();
require_once("db/connex.php");
$sql = "SELECT forum.*, forum.utilisateur_id, utilisateur.nom AS auteur
FROM forum
INNER JOIN utilisateur ON forum.utilisateur_id = utilisateur.id
ORDER BY date_publication DESC";
$result = mysqli_query($connex, $sql);
$title = "Forum";
include_once "header.php";
?>

<h1>Forum Maisonneuve</h1>

<?php if(isset($_SESSION['id'])){ ?>
<a href="cree-forum.php" class="bouton">Créer un article</a>
<?php } ?>
<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Article</th>
            <th>Auteur</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($result as $row){ ?>
        <tr>
            <td><?= $row['titre'] ?></td>
            <td><?= $row['article'] ?></td>
            <td><?= $row['auteur'] ?></td>
            <td><?= $row['date_publication'] ?></td>
            <td>
                <?php if(isset($_SESSION['id']) && $_SESSION['id'] == $row['utilisateur_id']){ ?>
                    <a href="editer-forum.php?id=<?= $row['id'] ?>" class="bouton">Modifier</a>
                    <form action="supp-forum.php" method="post">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="submit" value="Supprimer" class="bouton">
                    </form>
                    <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php include_once("footer.php"); ?>