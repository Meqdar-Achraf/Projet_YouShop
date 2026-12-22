<?php 
    require __DIR__ . '/../../../config/database.php';
    $statisticSql = 'SELECT (SELECT COUNT(produits.id)  FROM produits) AS total_produits,
    (SELECT COUNT(categories.id)  FROM categories) AS total_categories,
    (SELECT COUNT(tags.id)  FROM tags) AS total_tags';
    $statistics = $pdo->query($statisticSql)->fetchAll();

?>

<div class="grid gap-4 sm:grid-cols-3">
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-slate-500">Produits</p>
        <p class="text-4xl font-extrabold text-emerald-900"><?= (int) $statistics[0]['total_produits'] ?></p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-slate-500">Catégories</p>
        <p class="text-4xl font-extrabold text-emerald-900"><?= (int) $statistics[0]['total_categories'] ?></p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-slate-500">Tags</p>
        <p class="text-4xl font-extrabold text-emerald-900"><?= (int) $statistics[0]['total_tags'] ?></p>
    </div>
</div>