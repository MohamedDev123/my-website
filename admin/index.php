<?php
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST"){


$user=$_POST["user"];
$pass=$_POST["password"];

$pass_md5=md5($pass);

include("fun/connect.php");



$select="SELECT * FROM users WHERE username='$user' AND password='$pass_md5'";


$result=$conn->query($select);


$num=$result->num_rows;

$row=$result->fetch_assoc();

echo $num;

if($num > 0 && $row["permission"] =='2'){

	$_SESSION["login"]=$user;

header("location:dashboard.php");	
}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Lumino - Login</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
</head>
<body>
	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading">Log in</div>
				<div class="panel-body">
					<form role="form" action="<?= $_SERVER["PHP_SELF"]  ?>" method="post">
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="username" name="user" type="text" autofocus="">
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="Password" name="password" type="password" value="">
							</div>
							<?php
if($_SERVER["REQUEST_METHOD"]=='POST'){

	if($num > 0 && $row["permission"] =='1'){


		echo "<div class='alert alert.warning'> welcome your are $user error </div>";
		
	}else{
	echo "<div class='alert alert.danger'> error username or password </div>";

}
}



?>
							<!-- <a href="index.php" class="btn btn-primary">Login</a></fieldset> -->
							<button type="submit" class="btn btn-primary">Login</button>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	

<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</body>
</html>