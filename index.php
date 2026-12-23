<?php

require_once 'connect.php';

$stmt =$pdo->query(
	"SELECT *FROM employee ORDER BY emply_id DESC");

$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Employee</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Employee Management</h2>



	<?php if(isset($_GET['added'])){ ?>
		<P>Employee added successfully!</p>
	<?php } ?>

	<a href="add.php">Add Employee</a>
	<br><br>

<table border="1" cellpadding="10" style="width:100%" >
  <tr>
    <th>ID</th>
    <th>Employee Name</th>
    <th>Skill</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($employees as $employee){ ?>

  
  <tr>
    <td><?php echo htmlspecialchars($employee['emply_id']);?></td>
    <td><?php echo htmlspecialchars($employee['emply_name']);?></td>
    <td><?php echo htmlspecialchars($employee['emply_skill']);?></td>
    <td>
    	<a href="edit.php?id=<?php echo $employee['emply_id']; ?>">Edit</a>
    	|
    	<a href="delete.php?id=<?php echo $employee['emply_id']; ?>">Delete</a>
    </td>	

  </tr>
<?php } ?>
</table>

</body>
</html>

