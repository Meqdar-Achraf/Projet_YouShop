<?php 
// require __DIR__ . '/../../categories.php' ;

?>


<main class="flex-1 min-w-0 p-4 md:p-8 space-y-6">
<header class="flex justify-between items-center"><h1 class="text-2xl font-bold">Tableau de bord</h1><span class="w-10 h-10 rounded-full bg-emerald-900 text-white grid place-items-center font-bold" title="Administrateur">A</span></header>
<!-- statistics -->
<?php require __DIR__ . '/dashboard/statistics.php' ?>
<!-- produits -->
<section id="produits" class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
<h2 class="font-bold p-5">Produits</h2>
<table class="w-full text-left whitespace-nowrap">
<thead class="bg-slate-100 text-sm">
    <tr>
        <th class="p-3">ID</th>
        <th class="p-3">Produit</th>
        <th class="p-3">Catégorie</th>
        <th class="p-3">Tags</th>
        <th class="p-3">Prix</th>
        <th class="p-3">Stock</th>
        <th class="p-3">action</th>
    </tr>
</thead>
<tbody>
<?php require __DIR__ . '/dashboard/dash_produits.php' ?>
</tbody>
</table>
</section>
<!-- categories -->
<div class="grid gap-4 lg:grid-cols-2">
<section id="categories" class="bg-white border border-slate-200 rounded-xl p-5"><h2 class="font-bold mb-3">Catégories</h2>

<table class="w-full text-left whitespace-nowrap">
<thead class="bg-slate-100 text-sm">
    <tr>
        <th class="p-3">ID</th>
        <th class="p-3">Categorie</th>
        <th class="p-3">Contient</th>
        <th class="p-3">action</th>
    </tr>
</thead>
<tbody>
<?php require __DIR__ . '/dashboard/dash_categories.php' ?>
</tbody>
</table>
</section>
<!-- tags -->
<section id="tags" class="bg-white border border-slate-200 rounded-xl p-5"><h2 class="font-bold mb-3">Tags</h2>
<table class="w-full text-left whitespace-nowrap">
<thead class="bg-slate-100 text-sm">
    <tr>
        <th class="p-3">ID</th>
        <th class="p-3">Categorie</th>
        <th class="p-3">Contient</th>
        <th class="p-3">action</th>
    </tr>
</thead>
<tbody>
<?php require __DIR__ . '/dashboard/dash_tags.php' ?>
</tbody>
</table>
</section>
</div>
</main>
</body>
</html>