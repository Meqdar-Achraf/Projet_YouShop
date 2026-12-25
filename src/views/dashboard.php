<?php 
// require __DIR__ . '/../../categories.php' ;

?>


<main class="flex-1 min-w-0 p-4 md:p-8 space-y-6">
<header class="flex justify-between items-center"><h1 class="text-2xl font-bold">Tableau de bord</h1><span class="w-10 h-10 rounded-full bg-emerald-900 text-white grid place-items-center font-bold" title="Administrateur">A</span></header>
<!-- statistics -->
<?php require __DIR__ . '/dashboard/statistics.php' ?>
<!-- produits -->
<section id="produits" class="mb-10 bg-white border border-slate-200 rounded-xl overflow-x-auto">
    <section id="produits" class="bg-white border border-slate-200 rounded-xl">

<!-- barre de recherche -->
<div class="flex flex-col gap-3 p-5 border-b border-slate-200 lg:flex-row lg:items-center">
    <h2 class="font-bold lg:mr-auto">Produits</h2>
    <input id="recherche" type="search" placeholder="Rechercher un produit" aria-label="Rechercher un produit"
        class="border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-700 lg:w-64">
    <select id="filtre" aria-label="Filtrer par catégorie" class="border border-slate-300 rounded-lg bg-white px-3 py-2">
        <option value="">Toutes les catégories</option>
    </select>
    <select id="tri" aria-label="Trier les produits" class="border border-slate-300 rounded-lg bg-white px-3 py-2">
        <option value="">Trier par</option>
        <option value="nom-asc">Nom (A → Z)</option>
        <option value="nom-desc">Nom (Z → A)</option>
        <option value="prix-asc">Prix croissant</option>
        <option value="prix-desc">Prix décroissant</option>
    </select>

    <a href="src/views/produit_Formulaire.php" class="rounded-lg bg-emerald-900 px-4 py-2 text-center font-medium text-white hover:bg-emerald-800">+ Ajouter un produit</a>
</div>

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
 <div class="mt-5 ml-5">
<a href="src/views/Tag_categorieFromulaire.php" class="rounded-lg bg-emerald-900 px-4 py-2 text-center font-medium text-white hover:bg-emerald-800">+ Ajouter un Categorie/Tag</a>

 </div>
<div class="grid gap-4 lg:grid-cols-2">
<section id="categories" class="bg-white border border-slate-200 rounded-xl p-5 my-5"><h2 class="font-bold mb-3">Catégories</h2>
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
<section id="tags" class="bg-white border border-slate-200 rounded-xl p-5 my-5"><h2 class="font-bold mb-3">Tags</h2>
<table class="w-full text-left whitespace-nowrap">
<thead class="bg-slate-100 text-sm">
    <tr>
        <th class="p-3">ID</th>
        <th class="p-3">Tag</th>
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

<div class="max-w-5xl mx-auto grid gap-6 md:grid-cols-2 items-start mb-10">
    <?php 
    // require __DIR__ . '/../controller/Tags_controller.php';

     ?>
    <!-- Partie 2 : tags -->
    <section class="bg-white rounded-lg border border-slate-200 p-6">
      <h2 id="titre-tag" class="text-xl font-semibold mb-4">Ajouter un tag</h2>
      <form id="form-tag" action="src/controller/Tags_controller.php" method="POST" class="space-y-4">
        <input type="hidden" name="type" value="tag">
        <div>
          <label for="tag-nom" class="block text-sm font-medium mb-1">Nom</label>
          <input id="tag-nom" name="nom" type="text" required maxlength="50" value=""
                 class="w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex gap-3">
          <button type="submit" class="bg-indigo-600 text-white rounded-md px-4 py-2 hover:bg-indigo-700">Ajouter</button>
          <button type="reset" class="rounded-md border border-slate-300 px-4 py-2 hover:bg-slate-50">Effacer</button>
        </div>
      </form>
    </section>
    <!-- Partie 1 : catégories -->
    <section class="bg-white rounded-lg border border-slate-200 p-6">
      <h2 id="titre-categorie" class="text-xl font-semibold mb-4">Ajouter une catégorie</h2>
      <form id="form-categorie" action="" method="POST" class="space-y-4">
        <input type="hidden" name="type" value="categorie">
        <div>
          <label for="cat-nom" class="block text-sm font-medium mb-1">Nom</label>
          <input id="cat-nom" name="nom" type="text" required maxlength="100"
                 class="w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
          <label for="cat-desc" class="block text-sm font-medium mb-1">Description</label>
          <input id="cat-desc" name="description" type='text'
                    class="w-full rounded-md border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex gap-3">
          <button type="submit" class="bg-indigo-600 text-white rounded-md px-4 py-2 hover:bg-indigo-700">Ajouter</button>
          <button type="reset" class="rounded-md border border-slate-300 px-4 py-2 hover:bg-slate-50">Effacer</button>
        </div>
      </form>

    </section>
</div>

</main>

</body>
</html>