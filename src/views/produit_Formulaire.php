<?php
require __DIR__ . '/../../config/queries/categories.php';
require __DIR__ . '/../../config/queries/tags.php';
require __DIR__ . '/../../config/database.php';

$id = $_GET['id'];
function getProductToModify(PDO $pdo, $id): array|false {
  $sqlfindProduit = 'SELECT * FROM produits WHERE id = :id';
  $stmt = $pdo->prepare($sqlfindProduit);
  // $stmt->bindParam(':id', $id, PDO::PARAM_INT);
  $stmt->execute(['id'=> $id]);
  $produit = $stmt->fetch();
  return $produit;
};

$produitToModiy =  getProductToModify($pdo, $id);
if(!$produitToModiy){
  $action = 'Ajouter';
  }else {
    $action = 'Modifier';
  }
  echo('<pre>');
var_dump($produitToModiy['id']);
echo('</pre>');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $action ?> un produit</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 px-4 py-10">

  <main class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
    <h1 class="text-2xl font-bold"><?= htmlspecialchars($action) ?> un produit</h1>
    <p class="mt-1 text-sm text-slate-500">Les champs marqués * sont obligatoires.</p>

    <form id="formProduit" action="/src/controller/creatProduit.php" method="post" class="mt-6 grid gap-5 sm:grid-cols-2">
       <input id="id" name="id" type="hidden"  value="<?= $produitToModiy['id'] ?? '';?>">
      <div>
        <label for="nom" class="block text-sm font-medium">Nom *</label>
        <input id="nom" name="nom" type="text" required value="<?= $produitToModiy['nom'] ?? '';?>"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
      </div>

      <div>
        <label for="reference" class="block text-sm font-medium">Référence *</label>
        <input id="reference" name="reference" type="text" required value="<?= $produitToModiy['reference'] ?? '';?>"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
      </div>

      <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium">Description</label>
        <input id="description" name="description" rows="4" value="<?= $produitToModiy['description'] ?? '';?>"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"></input>
      </div>

      <div>
        <label for="quantite" class="block text-sm font-medium">Quantité *</label>
        <input id="quantite" name="quantite" type="number" min="0" step="1" required value="<?= $produitToModiy['quantite'] ?? '';?>"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
      </div>

      <div>
        <label for="prix" class="block text-sm font-medium">Prix (MAD) *</label>
        <input id="prix" name="prix" type="number" min="0" step="0.01" required value="<?= $produitToModiy['prix'] ?? '';?>"
          class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
      </div>

      <div class="sm:col-span-2">
        <label for="categorie" class="block text-sm font-medium">Catégorie *</label>
        <select id="categorie" name="categorie" required
          class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
          <option value="">Choisir une catégorie</option>
          <?php foreach($categories as $categorie):?>
          <option value="<?= htmlspecialchars($categorie['nom']);?>"><?= htmlspecialchars($categorie['nom']);?></option>
           <?php endforeach;?>
        </select>
      </div>

      <fieldset class="sm:col-span-2">
        <legend class="text-sm font-medium">Tags</legend>
        <div class="mt-2 flex flex-wrap gap-2">
          <?php foreach($tags as $tag):?>
          <label class="cursor-pointer">
            <input type="checkbox" name="tags[]" value="<?= htmlspecialchars($tag['nom']);?>" class="peer sr-only">
            <span class="block rounded-full border border-slate-300 px-4 py-1.5 text-sm peer-checked:border-indigo-600 peer-checked:bg-indigo-600 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"><?= htmlspecialchars($tag['nom']);?></span>
          </label>
           <?php endforeach;?>
        </div>
        <!-- <input type="file" name="image" id="image" accept="image/*" class='my-5 rounded-lg bg-slate-600 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700' required> -->
      </fieldset>

      <div class="flex justify-end gap-3 border-t border-slate-200 pt-5 sm:col-span-2">
        <button type="reset" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Réinitialiser</button>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Ajouter le produit</button>
      </div>
    </form>
  </main>

</body>
</html>