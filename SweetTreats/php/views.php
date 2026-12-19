<?php
function recipe_image(array $item, bool $priority = false): void {
    $image = $item['image'] ?? '';
    $seedImages = [
        'Cakes'=>['cake.svg','chocolate-cake'],
        'Cookies'=>['cookies.svg','chocolate-cookies'],
        'Desserts'=>['brownies.svg','brownies'],
        'Pastries'=>['pastries.svg','croissants'],
        'Chocolate Cake'=>['cake.svg','chocolate-cake'],
        'Vanilla Cake'=>['','vanilla-cake'],
        'Chocolate Cookies'=>['cookies.svg','chocolate-cookies'],
        'Butter Cookies'=>['','butter-cookies'],
        'Chocolate Brownies'=>['brownies.svg','brownies'],
        'Chocolate Pudding'=>['','chocolate-pudding'],
        'Croissants'=>['pastries.svg','croissants'],
        'Cinnamon Rolls'=>['','cinnamon-rolls'],
    ];
    $seed = $seedImages[$item['name']] ?? null;
    if ($seed && $image === ($seed[0] === '' ? '' : 'images/' . $seed[0])) {
        $photo = 'images/' . $seed[1] . '.webp';
        if (is_file(__DIR__ . '/../' . $photo)) $image = $photo;
    }
    if (!preg_match('~^images/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp|svg)$~i', $image)
        || !is_file(__DIR__ . '/../' . $image)) $image = 'images/recipe.svg';
    echo '<img src="' . e($image) . '" alt="' . e($item['name']) . '" width="480" height="320"' . ($priority ? ' fetchpriority="high"' : ' loading="lazy"') . ' decoding="async">';
}
function cards(array $items, bool $quickView = false): void {
    if (!$items) { echo '<p>No recipes found.</p>'; return; }
    echo '<div class="card-grid">';
    foreach ($items as $item) {
        echo '<article class="card">';
        recipe_image($item);
        echo '<h3>' . e($item['name']) . '</h3><p>' . e($item['category']) . '</p>';
        echo '<a class="btn-link" href="details.php?id=' . (int)$item['id'] . '">View Recipe Details</a>';
        if ($quickView) {
            // JS opens a quick-view modal with these; without JS this link still opens the details page.
            echo ' <a class="btn-link view-recipe" href="details.php?id=' . (int)$item['id'] . '" data-name="' . e($item['name']) . '" data-ingredients="' . e($item['ingredients'] ?? '') . '">Quick view</a>';
        }
        echo '</article>';
    }
    echo '</div>';
}
function search_form(string $q = ''): void {
    ?>
    <form class="form form-inline search-form" method="get" action="search.php" novalidate>
    <label for="q">Recipe Name</label><input type="search" name="q" id="q" maxlength="150" value="<?= e($q) ?>" placeholder="e.g. Chocolate" required>
    <button>Search</button></form>
    <?php
}


