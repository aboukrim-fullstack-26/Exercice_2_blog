<h1>Gestion des commentaires</h1>

<p><a class="buttonGreen" href="index.php?action=admin">Retour à l'édition</a> | <a class="buttonGreen" href="index.php?action=monitoring">Monitoring</a></p>

<?php if (empty($comments)) : ?>
    <p>Aucun commentaire à afficher.</p>
<?php else : ?>
    <table class="monitoringTable">
        <thead>
            <tr>
                <th>Article</th>
                <th>Auteur</th>
                <th>Commentaire</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $index => $comment) : ?>
                <tr class="<?= ($index % 2 === 0) ? 'monitoringEven' : 'monitoringOdd' ?>">
                    <td>
                        <a href="index.php?action=article&id=<?= (int) $comment['article_id'] ?>">
                            <?= htmlspecialchars($comment['article_title']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($comment['comment_author']) ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($comment['comment_content'], 0, 120, '...')) ?></td>
                    <td><?= htmlspecialchars($comment['comment_date']) ?></td>
                    <td>
                        <form method="post" action="index.php?action=deleteComment" onsubmit="return confirm('Supprimer ce commentaire ?');">
                            <input type="hidden" name="idComment" value="<?= (int) $comment['comment_id'] ?>">
                            <input type="hidden" name="idArticle" value="<?= (int) $comment['article_id'] ?>">
                            <input type="hidden" name="redirect" value="commentsAdmin">
                            <button type="submit" class="buttonGreen">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
