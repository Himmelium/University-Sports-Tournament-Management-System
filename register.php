<?php require_once 'includes/header.php'; ?>
<section class="card narrow">
    <h1>Student sign up</h1>
    <form action="insert_student.php" method="post">
        <label>Student login ID<input name="login_id" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>First name<input name="first_name" required></label>
        <label>Last name<input name="last_name" required></label>
        <label>Department<input name="department" required></label>
        <label>Batch year<input type="number" name="batch_year" min="2000" max="2100" required></label>
        <label>Date of birth (optional)<input type="date" name="date_of_birth"></label>
        <label>Password (8+ characters)<input type="password" name="password" minlength="8" required></label>
        <button type="submit">Create student account</button>
    </form>
</section>
<?php require_once 'includes/footer.php'; ?>
