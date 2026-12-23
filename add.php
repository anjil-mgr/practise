<?php

require_once 'connect.php';

$errors = [];

if(isset($_POST['add_employee'])){
	$name = trim($_POST['name'] ?? '');
	$skill = trim($_POST['skill'] ?? '');

if($name === ''){
	$errors[] = "Employee name id required";
}
if($skill === ''){
	$errors[] = "Skill is required";
} 
if(empty($errors)){

	$sql = "INSERT INTO employee (emply_name, emply_skill)
	values(:name, :skill)";

	$stmt = $pdo ->prepare($sql);

	$stmt ->execute([
			'name' => $name,
			'skill' => $skill
		]);

	header("Location: index.php?added=1");
	exit;

	}
	
}


?>
<!DOCTYPE html>
<html>
<head>
	<title>Add Employee</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Employee</h2>

<?php foreach ($errors as $err){ ?>
	<p><?php echo htmlspecialchars($err); ?></p>
<?php }?>

<form method ="POST">

  <label >Employee name:</label><br>
  <input type="text" name="name"  value="<?php echo htmlspecialchars($_POST['emply_name'] ?? ''); ?>">
  <br><br>

  <label >Employee Skill:</label><br>

  <input type="text" name="skill"  value="<?php echo htmlspecialchars($_POST['emply_skill'] ?? ''); ?>"><br><br>

<button type="submit" name="add_employee">
Add Employee
</button>

</form> 
</body>
</html>
