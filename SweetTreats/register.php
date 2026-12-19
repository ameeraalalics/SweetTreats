<?php
require __DIR__ . '/php/auth.php';
require __DIR__ . '/php/db.php';
require __DIR__ . '/php/views.php';
if (isset($_SESSION['user_id'])) redirect('manage_recipes.php');

$errors = [];
$fullName = '';
$email = '';

// The form was submitted: all three fields exist in $_POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['full_name'], $_POST['email'], $_POST['password'])) {
    check_post();
    $fullName = input($_POST, 'full_name');
    $email = input($_POST, 'email');
    $password = is_string($_POST['password']) ? $_POST['password'] : '';

    // Server-side validation (never trust only the JavaScript checks)
    if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) $errors[] = 'Full name must be 3 to 100 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 6 || strlen($password) > 72) $errors[] = 'Password must be 6 to 72 characters.';

    if (!$errors) {
        // SELECT: is the email already used?
        if (rows('SELECT id FROM users WHERE email=?', 's', $email)) {
            $errors[] = 'This email is already registered. Please log in.';
        } else {
            // INSERT: create the account (password is stored hashed, never as plain text)
            query('INSERT INTO users(full_name,email,password_hash) VALUES (?,?,?)', 'sss',
                $fullName, $email, password_hash($password, PASSWORD_DEFAULT));
            $_SESSION['notice'] = 'Account created. You can log in now.';
            redirect('login.php');
        }
    }
}
$title = 'Sign Up'; require __DIR__ . '/php/header.php'; ?>
<section class="page"><h1><?= e($title) ?></h1>
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endforeach; ?>
<form class="form" id="signupForm" method="post" action="register.php" novalidate><?php csrf_field(); ?>
<div class="field"><label for="full_name">Full Name</label><input name="full_name" id="full_name" type="text" maxlength="100" value="<?= e($fullName) ?>" placeholder="Enter your full name" required autocomplete="name"></div>
<div class="field"><label for="email">Email</label><input name="email" id="email" type="email" maxlength="150" value="<?= e($email) ?>" placeholder="Enter your email" required autocomplete="username"></div>
<div class="field"><label for="password">Password</label><input name="password" id="password" type="password" maxlength="72" placeholder="At least 6 characters" required autocomplete="new-password"><small class="hint" id="passwordHint">Password length: 0 / 6 minimum</small></div>
<button type="submit">Sign Up</button></form>
<p>Already have an account? <a href="login.php">Login</a></p>
</section><?php require __DIR__ . '/php/footer.php'; ?>
