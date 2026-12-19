<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | SweetTreats</title>
<link rel="stylesheet" href="css/style.css"></head>
<body><main class="container">
<nav class="site-nav" aria-label="Main navigation"><a class="wordmark" href="index.php">SweetTreats</a><div class="nav-links">
<a href="index.php">Home</a><a href="recipes.php">Recipes</a><a href="search.php">Search</a><a href="categories.php">Categories</a>
<?php if (isset($_SESSION['user_id'])): ?>
<a href="manage_recipes.php">Manage Recipes</a><form action="logout.php" method="post"><?php csrf_field(); ?><button>Logout</button></form>
<?php else: ?><a href="login.php">Login</a><a href="register.php">Sign Up</a><?php endif; ?>
</div></nav>
<?php if (isset($_SESSION['notice'])): ?><p class="notice" role="status"><?= e($_SESSION['notice']) ?></p><?php unset($_SESSION['notice']); endif; ?>
