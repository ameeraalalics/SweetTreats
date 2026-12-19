<?php
require __DIR__ . '/php/auth.php';
require_login();
check_post();
require __DIR__ . '/php/db.php';
$recipeId=isset($_POST['id']) ? id($_POST) : 0;
if (!$recipeId) { http_response_code(400); exit('Invalid recipe ID.'); }
$stmt=query('DELETE FROM recipes WHERE id=?','i',$recipeId);
$_SESSION['notice']=$stmt->affected_rows ? 'Recipe deleted.' : 'Recipe not found.';
redirect('manage_recipes.php');

