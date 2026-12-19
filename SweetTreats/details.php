<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
$recipe=rows('SELECT r.*, c.name AS category FROM recipes r JOIN categories c ON c.id=r.category_id WHERE r.id=?','i',id($_GET))[0] ?? null;
if (!$recipe) http_response_code(404);
$title = 'Recipe Details'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<?php if (!$recipe): ?><p>Recipe not found.</p><?php else: ?>
<h2><?= e($recipe['name']) ?></h2><div class="details-layout"><?php recipe_image($recipe); ?>
<div class="details-text"><h3>Ingredients</h3><ul><?php foreach (preg_split('/\R/u',$recipe['ingredients']) as $line): if (trim($line)!==''): ?><li><?= e($line) ?></li><?php endif; endforeach; ?></ul>
<h3>Preparation Steps</h3><ol><?php foreach (preg_split('/\R/u',$recipe['preparation_steps']) as $line): if (trim($line)!==''): ?><li><?= e($line) ?></li><?php endif; endforeach; ?></ol></div></div><?php endif; ?>
</section><?php require __DIR__ . '/php/footer.php'; ?>
