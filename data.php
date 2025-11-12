<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>admin</title>
</head>
<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio";

$conn = new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
	die("Connection Faild : " . $conn->connect_error);
}

if(isset($_POST['submit'])){
$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO data(name,email) VALUES('$name','$email')";
mysqli_query($conn,$sql);
}
?>
<center>
 <table class="table table-hover" border="1">
<?php
echo "<tr>
		<td>Name</td>
		<td>Email</td>
		</tr>";

	$sql = "SELECT * FROM data";
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
       echo "<tr><td>" . $row["name"] .
        "</td><td>" . $row["email"] .
        "</td></tr>";
    }
}
    ?>
</table> 
</center>
</body>
</html>