<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
$q=input($_GET,'q');
$submitted=isset($_GET['q']);
$valid=$q!=='' && mb_strlen($q)<=150;
if ($submitted && !$valid) http_response_code(400);
$pattern='%' . strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']) . '%';
$items=$valid ? rows("SELECT r.*, c.name AS category FROM recipes r JOIN categories c ON c.id=r.category_id WHERE r.name LIKE ? ESCAPE '!' ORDER BY r.name",'s',$pattern) : [];
$title = 'Search for Recipes'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<?php search_form($q); ?>
<?php if ($submitted && $valid) cards($items); elseif ($submitted) echo '<p>Enter a recipe name of up to 150 characters.</p>'; ?>
</section><?php require __DIR__ . '/php/footer.php'; ?>
