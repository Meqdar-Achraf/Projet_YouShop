<?php
    require __DIR__ . '/../../../config/queries/tags.php';
    
?>

<?php foreach($tags as $tag):?>

<tr class="border-t border-slate-200">
    <td class="p-3 font-medium"><?= htmlspecialchars($tag['id'])?></td>
    <td class="p-3 font-medium"><?= htmlspecialchars($tag['nom'])?></td>
    <td class="p-3 text-slate-500"><?= htmlspecialchars($tag['total_produits'])?> produits</td>
    <td class="p-3 ">
        
        <form action="src/controller/Tags_controller.php" method='POST'>
            <input type="hidden" name='id' value='<?= (int) htmlspecialchars($tag['id'])?>'>
            <button type='submit' class='bg-blue-500 hover:bg-blue-700 text-white font-small py-1 px-3 rounded-full'>Modifier</button>
        <a href="src/controller/Tags_controller.php?id=<?= (int) htmlspecialchars($tag['id'])?>" class='bg-red-500 hover:bg-red-700 text-white font-small py-1 px-3 rounded-full'>supprimer</a>
        </form>
    </td>
</tr>
    <?php endforeach;?>