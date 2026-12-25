<?php
require_once 'DBconnect.php';
require_once 'includes/functions.php';

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admins");
$admin_count = (int) mysqli_fetch_assoc($result)['total'];
if ($admin_count > 0) {
    $_SESSION['message'] = 'An administrator account already exists. Please log in.';
    header('Location: index.php');
    exit;
}
require_once 'includes/header.php';
?>
<section class="card narrow">
    <h1>First administrator setup</h1>
    <form action="insert_admin.php" method="post">
        <label>Admin login ID<input name="login_id" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>First name<input name="first_name" required></label>
        <label>Last name<input name="last_name" required></label>
        <label>Designation<input name="designation" value="Tournament Administrator" required></label>
        <label>Password (8+ characters)<input type="password" name="password" minlength="8" required></label>
        <button type="submit">Create first admin</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
