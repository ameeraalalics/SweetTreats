<?php
require __DIR__ . '/auth.php';
require_login();
require __DIR__ . '/db.php';
$recipeId=$editing ? id($_GET) : 0;
$values=$editing ? (rows('SELECT * FROM recipes WHERE id=?','i',$recipeId)[0] ?? null)
    : ['name'=>'','category_id'=>0,'image'=>'','ingredients'=>'','preparation_steps'=>''];
$title=$editing ? 'Edit Recipe' : 'Add Recipe';
if ($values===null) {
    http_response_code(404);
    require __DIR__ . '/header.php';
    echo '<section class="page"><h1>Recipe not found</h1><a href="manage_recipes.php">Back to recipes</a></section>';
    require __DIR__ . '/footer.php';
    return;
}
$categories=rows('SELECT id,name FROM categories ORDER BY name');
$errors=[];
$action=$editing ? "edit_recipe.php?id=$recipeId" : 'add_recipe.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['name'], $_POST['category_id'], $_POST['ingredients'], $_POST['preparation_steps'])) {
    check_post();
    $limits=['name'=>150,'ingredients'=>10000,'preparation_steps'=>10000];
    $labels=['name'=>'Recipe name','ingredients'=>'Ingredients','preparation_steps'=>'Preparation steps'];
    foreach ($limits as $key=>$max) {
        $values[$key]=input($_POST,$key);
        if ($values[$key]==='' || mb_strlen($values[$key])>$max) $errors[]=$labels[$key]." must contain 1 to $max characters.";
    }
    $values['category_id']=id($_POST,'category_id');
    if (!in_array($values['category_id'],array_map('intval',array_column($categories,'id')),true)) $errors[]='Choose a valid category.';
    $values['image']=input($_POST,'image');
    if ((isset($_POST['image']) && !is_string($_POST['image'])) || ($values['image']!=='' &&
        (!preg_match('~^images/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp|svg)$~i',$values['image']) || !is_file(__DIR__.'/../'.$values['image'])))) {
        $errors[]='Choose an existing project image.';
    }
    if (!$errors) {
        $args=[$values['category_id'],$values['name'],$values['image'],$values['ingredients'],$values['preparation_steps']];
        try {
            if ($editing) {
                $stmt=query('UPDATE recipes SET category_id=?,name=?,image=?,ingredients=?,preparation_steps=? WHERE id=?','issssi',...array_merge($args,[$recipeId]));
                if (!$stmt->affected_rows && !rows('SELECT id FROM recipes WHERE id=?','i',$recipeId)) {
                    $_SESSION['notice']='Recipe not found.';
                    redirect('manage_recipes.php');
                }
            } else {
                query('INSERT INTO recipes(category_id,name,image,ingredients,preparation_steps) VALUES (?,?,?,?,?)','issss',...$args);
            }
            $_SESSION['notice']=$editing ? 'Recipe updated.' : 'Recipe added.';
            redirect('manage_recipes.php');
        } catch (mysqli_sql_exception $error) {
            error_log($error->getMessage());
            $errors[]='The recipe could not be saved. Please try again.';
        }
    }
}
require __DIR__ . '/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endforeach; ?>
<form class="form" id="recipeForm" method="post" action="<?= e($action) ?>" novalidate><?php csrf_field(); ?>
<div class="field"><label for="name">Recipe Name</label><input id="name" name="name" maxlength="150" value="<?= e($values['name']) ?>" required></div>
<div class="field"><label for="category">Category</label><select id="category" name="category_id" required><option value="">Choose a category</option>
<?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (int)$category['id']===(int)$values['category_id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="image">Image</label><select id="image" name="image"><option value="">Default image</option>
<?php foreach (glob(__DIR__.'/../images/*.{jpg,jpeg,png,webp,svg}',GLOB_BRACE) ?: [] as $path): $image='images/'.basename($path); ?><option value="<?= e($image) ?>" <?= $image===$values['image'] ? 'selected' : '' ?>><?= e(basename($path)) ?></option><?php endforeach; ?></select></div>
<div class="field"><label for="ingredients">Ingredients (one per line)</label><textarea id="ingredients" name="ingredients" rows="5" maxlength="10000" required><?= e($values['ingredients']) ?></textarea></div>
<div class="field"><label for="steps">Preparation Steps (one per line)</label><textarea id="steps" name="preparation_steps" rows="5" maxlength="10000" required><?= e($values['preparation_steps']) ?></textarea></div>
<button type="submit">Save Recipe</button> <a href="manage_recipes.php">Cancel</a></form></section>
<?php require __DIR__ . '/footer.php'; ?>

