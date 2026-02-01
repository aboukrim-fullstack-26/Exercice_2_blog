<?php 
    /** 
     * Affichage de la partie admin : liste des articles avec un bouton "modifier" pour chacun. 
     * Et un formulaire pour ajouter un article. 
     */
?>

<?php // ===== DÉBUT DE CODE MODIFIÉ / AJOUTÉ PAR L'ÉTUDIANT ===== ?>
<?php // ===== DÉBUT DE CODE MODIFIÉ / AJOUTÉ PAR L'ÉTUDIANT ===== ?>
<div class="adminHeader">
    <h2>Edition des articles</h2>
    <div class="adminLinks">
        <a class="buttonGreen" href="index.php?action=monitoring" class="buttonGreen">Monitoring</a>
        <a class="buttonGreen" href="index.php?action=commentsAdmin" class="buttonGreen">Commentaires</a>
    </div>
</div>
<?php // ===== FIN DE CODE MODIFIÉ PAR L'ÉTUDIANT ===== ?>
<?php // ===== FIN DE CODE MODIFIÉ PAR L'ÉTUDIANT ===== ?>

<div class="adminArticle">
    <?php foreach ($articles as $article) { ?>
        <div class="articleLine">
            <div class="title"><?= $article->getTitle() ?></div>
            <div class="content"><?= $article->getContent(200) ?></div>
            <div><a class="submit" href="index.php?action=showUpdateArticleForm&id=<?= $article->getId() ?>">Modifier</a></div>
            <div><a class="submit" href="index.php?action=deleteArticle&id=<?= $article->getId() ?>" <?= Utils::askConfirmation("Êtes-vous sûr de vouloir supprimer cet article ?") ?> >Supprimer</a></div>
        </div>
    <?php } ?>
</div>

<a class="submit" href="index.php?action=showUpdateArticleForm">Ajouter un article</a>
