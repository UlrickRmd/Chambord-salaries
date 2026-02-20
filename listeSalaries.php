<?php
require_once('header.html');
require_once("fonctions.php");
$lesSalaries = getLesSalaries();
?>
<td><a href="contact.html">Ajouter</a></td>
<div class="container my-5">
<table class="table table-hover">
<th>id</th>
<th>nom</th>
<th>prenom</th>
<th>date-naissance</th>
<th>date-embauche</th>
<th>salaire</th>
<th>service</th>
<th>Modifier</th>
<th>Supprimer</th>
<?php foreach ($lesSalaries as $leSalarie): ?>
<tr>
<td><?= htmlspecialchars( $leSalarie['id']); ?></td>
<td><?= htmlspecialchars( $leSalarie['nom']); ?></td>
<td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
<td><?= htmlspecialchars( $leSalarie['date_naissance']); ?></td>
<td><?= htmlspecialchars( $leSalarie['date_embauche']); ?></td>
<td><?= htmlspecialchars( $leSalarie['salaire']); ?></td>
<td><?= htmlspecialchars( $leSalarie['service']); ?></td>
<td><a href="updateContact.php?id=<?= $leSalarie['id'] ?>">Modifier</a></td>
<td><a href="deleteContact.php?id=<?= $leSalarie['id'] ?>">Supprimer</a></td>


</tr>
<?php endforeach; ?>

</table>
</div>
<?php
require_once('footer.html');
?>