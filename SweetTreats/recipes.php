<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
$categories=rows('SELECT * FROM categories ORDER BY name');
$category=id($_GET,'category');
$valid=!isset($_GET['category']) || in_array($category,array_map('intval',array_column($categories,'id')),true);
if (!$valid) http_response_code(400);
$items=$valid ? ($category ? rows('SELECT r.*, c.name AS category FROM recipes r JOIN categories c ON c.id=r.category_id WHERE r.category_id=? ORDER BY r.name','i',$category) : rows('SELECT r.*, c.name AS category FROM recipes r JOIN categories c ON c.id=r.category_id ORDER BY r.name')) : [];
$title = 'Our Dessert Recipes'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<p>Explore our delicious homemade recipes.</p>
<ul class="chip-list"><li><a href="recipes.php">All recipes</a></li><?php foreach ($categories as $item): ?><li><a href="recipes.php?category=<?= (int)$item['id'] ?>"><?= e($item['name']) ?></a></li><?php endforeach; ?></ul>
<?php if ($valid): ?>
<div class="filter-bar"><label for="recipeFilter">Filter by name</label><input type="search" id="recipeFilter" maxlength="150" placeholder="Type to filter the recipes below..." autocomplete="off"></div>
<p id="noResults" hidden>No recipes match your filter.</p>
<div id="recipeGrid"><?php cards($items, true); ?></div>
<?php else: echo '<p>Choose a valid category.</p>'; endif; ?>
</section><?php require __DIR__ . '/php/footer.php'; ?>
