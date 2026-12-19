<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
$categories=rows('SELECT * FROM categories ORDER BY id');
$byCategory=[];
foreach (rows('SELECT id, category_id, name FROM recipes ORDER BY name') as $recipe) $byCategory[$recipe['category_id']][]=$recipe;
$title = 'Dessert Categories'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<div class="card-grid"><?php foreach ($categories as $category): ?>
<article class="card"><h2><a href="recipes.php?category=<?= (int)$category['id'] ?>"><?= e($category['name']) ?></a></h2>
<?php recipe_image($category); ?><ul><?php foreach ($byCategory[$category['id']] ?? [] as $recipe): ?><li><a href="details.php?id=<?= (int)$recipe['id'] ?>"><?= e($recipe['name']) ?></a></li><?php endforeach; ?></ul></article>
<?php endforeach; ?></div>
</section><?php require __DIR__ . '/php/footer.php'; ?>
