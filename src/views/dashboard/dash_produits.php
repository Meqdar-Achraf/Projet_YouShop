<?php
    require __DIR__ . '/../../../config/queries/produits.php';


?>

<?php foreach($produits as $produit) :?>
<tr class="border-t border-slate-200">
    <td class="p-3 font-medium"><?= htmlspecialchars($produit['id'])?></td>
    <td class="p-3 font-medium"><?= htmlspecialchars($produit['nom'])?></td>
    <td class="p-3"><?= htmlspecialchars($produit['categorie'])?></td>
    <td class="p-3 space-x-1">
    <?php $produit_tags = explode(",", $produit['tags']); ?>
    <?php foreach($produit_tags as $tag) :?>
        <span class="inline-block rounded-full bg-emerald-100 text-emerald-900 text-xs px-2 py-1"><?= htmlspecialchars($tag)?></span>
    <?php endforeach;?>
    </td>
    <td class="p-3"><?= htmlspecialchars($produit['prix'])?> DH</td>
    <td class="p-3 "><?= htmlspecialchars($produit['quantite'])?></td>
    <td class="p-3 ">
        <a href="src/views/produit_Formulaire.php?id=<?= htmlspecialchars($produit['id'])?>"><button class='bg-blue-500 hover:bg-blue-700 text-white font-small py-1 px-3 rounded-full'>Modifier</button></a>
        <a href="src/controller/delete.php?id=<?= htmlspecialchars($produit['id'])?>"><button class='bg-red-500 hover:bg-red-700 text-white font-small py-1 px-3 rounded-full'>supprimer</button></a>
    </td>
</tr>

<?php endforeach;?>