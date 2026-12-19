<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
if (isset($_SESSION['user_id'])) redirect('manage_recipes.php');
$error=''; $email='';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['email'], $_POST['password'])) {
    check_post();
    $email=input($_POST,'email');
    $password=$_POST['password'];
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150 || !is_string($password) || $password==='' || strlen($password)>72) {
        $error='Enter a valid email and password.';
    } else {
        $user=rows('SELECT id,password_hash FROM users WHERE email=?','s',$email)[0] ?? null;
        if ($user && password_verify($password,$user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION=['user_id'=>(int)$user['id'],'notice'=>'You are signed in.'];
            redirect('manage_recipes.php');
        }
        $error='Incorrect email or password.';
    }
}
$title = 'Login'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form class="form" id="loginForm" method="post" action="login.php" novalidate><?php csrf_field(); ?>
<div class="field"><label for="email">Email</label><input name="email" id="email" type="email" maxlength="150" value="<?= e($email) ?>" required autocomplete="username"></div>
<div class="field"><label for="password">Password</label><input name="password" id="password" type="password" maxlength="72" required autocomplete="current-password"><small class="hint" id="passwordHint">Password length: 0 / 6 minimum</small></div><button type="submit">Login</button></form>
<p>New here? <a href="register.php">Create an account</a></p>
</section><?php require __DIR__ . '/php/footer.php'; ?>
