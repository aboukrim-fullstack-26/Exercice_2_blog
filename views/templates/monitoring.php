<?php // ===== DÉBUT DE CODE MODIFIÉ / AJOUTÉ PAR L'ÉTUDIANT ===== ?>
<?php
/**
 * Page de monitoring : tableau des articles avec tri.
 * Variables :
 *  - $rows : tableau de lignes (id, title, date_creation, views, comment_count)
 *  - $sort : colonne courante
 *  - $order : asc|desc
 */

function buildSortLink(string $label, string $column, string $currentSort, string $currentOrder) : string
{
    $newOrder = "asc";
    if ($currentSort === $column && $currentOrder === "asc") {
        $newOrder = "desc";
    }

    $arrow = "";
    if ($currentSort === $column) {
        $arrow = ($currentOrder === "asc") ? " ▲" : " ▼";
    }

    $url = "index.php?action=monitoring&sort=" . urlencode($column) . "&order=" . urlencode($newOrder);
    return '<a class="monitoringSort" href="' . $url . '">' . Utils::format($label) . $arrow . '</a>';
}
?>

<div class="adminHeader">
    <h2>Monitoring du blog</h2>
    <div class="adminLinks">
        <a class="submit" href="index.php?action=admin">Retour à l'édition</a>
    </div>
</div>

<table class="monitoringTable">
    <thead>
        <tr>
            <th><?= buildSortLink("Titre", "title", $sort, $order) ?></th>
            <th><?= buildSortLink("Date de publication", "date", $sort, $order) ?></th>
            <th><?= buildSortLink("Vues", "views", $sort, $order) ?></th>
            <th><?= buildSortLink("Commentaires", "comments", $sort, $order) ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)) { ?>
            <tr>
                <td colspan="4" class="info">Aucun article.</td>
            </tr>
        <?php } else { ?>
            <?php foreach ($rows as $index => $row) { ?>
                <tr class="<?= ($index % 2 === 0) ? 'monitoringEven' : 'monitoringOdd' ?>">
                    <td><a class="info" href="index.php?action=showArticle&id=<?= (int)$row['id'] ?>"><?= Utils::format($row['title']) ?></a></td>
                    <td><?= Utils::convertDateToFrenchFormat($row['date_creation']) ?></td>
                    <td><?= (int)$row['views'] ?></td>
                    <td><?= (int)$row['comment_count'] ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
    </tbody>
</table>
<?php // ===== FIN DE CODE MODIFIÉ PAR L'ÉTUDIANT ===== ?>
