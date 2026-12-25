<?php
require_once 'includes/functions.php';
if (!empty($_SESSION['login_id'])) {
    header('Location: home.php');
    exit;
}
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>Log in</h1>
    <form action="login.php" method="post">
        <label>Login ID<input name="login_id" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button type="submit">Log in</button>
    </form>
    <p>New student? <a href="register.php">Create an account</a></p>
</section>
<?php require_once 'includes/footer.php'; ?>
