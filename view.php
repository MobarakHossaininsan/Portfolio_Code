<?php include "db_conn.php"; ?>
<!DOCTYPE html>
<html>
<head>
	<title>View</title>
	<style>
		body {
			display: flex;
			justify-content: center;
			flex-wrap: wrap;
			min-height: 200vh;
		}
		.alb {
			width: 200px;
			height: 200px;
			padding: 5px;
		}
		.alb img {
			width: 100%;
			height: 100%;
		}
		a {
			text-decoration: none;
			color: black;
		}
	</style>
</head>
<body>
     <a href="pot.php"></a>
		
<div class="alb">
		<table border="1">
		  <tr>
		    <td><center>Images</center></td>
		  </tr>

     <?php 
          $sql = "SELECT * FROM persons";
          $res = mysqli_query($conn,  $sql);

          if (mysqli_num_rows($res) > 0) {
          	while ($images = mysqli_fetch_assoc($res)) {  ?>
               <tr>
				    <td><img src="uploads/<?=$images['pic']?>" width="100" height="100"></td>
				</tr>	
          		
    <?php } }?>

    </table>
</div>

</body>
</html>