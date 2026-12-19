<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';

$categories = rows('SELECT * FROM categories ORDER BY id');
$recipes = rows('SELECT r.*, c.name AS category FROM recipes r JOIN categories c ON c.id=r.category_id ORDER BY r.id LIMIT 4');
$featured = array_shift($recipes);
$title = 'Welcome to SweetTreats';
require __DIR__ . '/php/header.php';
?>
<section class="home-hero">
    <div class="hero-copy">
        <p class="greeting" id="greeting" aria-live="polite">Welcome to SweetTreats</p>
        <h1>Homemade desserts<br> worth sharing</h1>
        <p>Find your next bake, from soft butter cookies to rich chocolate cake.</p>
        <a class="btn-link" href="recipes.php">Browse recipes</a>
    </div>
    <?php if ($featured): ?>
    <a class="hero-feature" href="details.php?id=<?= (int)$featured['id'] ?>">
        <?php recipe_image($featured, true); ?>
        <span><?= e($featured['name']) ?> <span aria-hidden="true">↗</span></span>
    </a>
    <?php endif; ?>
</section>
<section class="home-search" aria-label="Find a recipe">
    <h2>Find a recipe</h2>
    <?php search_form(); ?>
</section>
<section class="page home-section">
    <h2>Browse by category</h2>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
        <a class="category-tile" href="recipes.php?category=<?= (int)$category['id'] ?>">
            <?php recipe_image($category); ?>
            <span><?= e($category['name']) ?> <span aria-hidden="true">↗</span></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php if ($recipes): ?>
<section class="page home-section">
    <div class="section-heading"><h2>More to bake</h2><a href="recipes.php">All recipes →</a></div>
    <?php cards($recipes); ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/php/footer.php'; ?>

