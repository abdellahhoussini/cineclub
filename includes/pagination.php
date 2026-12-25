<?php
if ($pagination["nombre_de_pages"] <= 1) {
    return;
}

$pageCourante = $pagination["page"];
?>
<nav class="pagination" aria-label="Pagination">
    <?php if ($pageCourante > 1): ?>
        <a href="<?= echapperHtml(urlAvec(["page" => $pageCourante - 1])) ?>">← Précédent</a>
    <?php endif; ?>

    <?php for ($numeroDePage = 1; $numeroDePage <= $pagination["nombre_de_pages"]; $numeroDePage++): ?>
        <?php if ($numeroDePage === $pageCourante): ?>
            <span class="actif" aria-current="page"><?= $numeroDePage ?></span>
        <?php else: ?>
            <a href="<?= echapperHtml(urlAvec(["page" => $numeroDePage])) ?>"><?= $numeroDePage ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($pageCourante < $pagination["nombre_de_pages"]): ?>
        <a href="<?= echapperHtml(urlAvec(["page" => $pageCourante + 1])) ?>">Suivant →</a>
    <?php endif; ?>
</nav>
