<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
require_login();
$recipes=rows('SELECT r.*, c.name AS category FROM recipes r JOIN categories c ON c.id=r.category_id ORDER BY r.name');
$title = 'Manage Recipes'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<p><a class="btn-link" href="add_recipe.php">Add Recipe</a></p>
<?php if (!$recipes): ?><p>No recipes yet.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Recipe</th><th>Category</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($recipes as $recipe): ?><tr><td><?= e($recipe['name']) ?></td><td><?= e($recipe['category']) ?></td><td>
<a href="edit_recipe.php?id=<?= (int)$recipe['id'] ?>">Edit</a>
<form class="inline" action="delete_recipe.php" method="post" onsubmit="return confirm('Delete this recipe?');"><?php csrf_field(); ?><input type="hidden" name="id" value="<?= (int)$recipe['id'] ?>"><button>Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
</section><?php require __DIR__ . '/php/footer.php'; ?>
