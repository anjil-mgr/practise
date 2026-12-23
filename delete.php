
<?php

require_once 'connect.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    exit("Invalid ID. <a href='index.php'>Back</a>");
}

// Confirm first, execute on POST
if (isset($_POST['delete_employee'])) {

    $stmt = $pdo->prepare(
        "DELETE FROM employee WHERE emply_id = ?"
    );

    $stmt->execute([$id]);

    header("Location: index.php?deleted=1");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM employee WHERE emply_id = ?"
);

$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    exit("EMPLOYEE not found. <a href='index.php'>Back</a>");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Employee</title>
</head>
<body>

    <h2>Delete Employee?</h2>

    <p>
        Are you sure you want to delete
        <strong>
            <?php echo htmlspecialchars($employee['emply_name']); ?>
        </strong>
        (<?php echo htmlspecialchars($employee['emply_skill']); ?>)?
    </p>

    <form method="POST">

        <button type="submit" name="delete_employee">
            Yes, Delete
        </button>

        &nbsp;

        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
