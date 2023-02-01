<!DOCTYPE html>
<head>
<html>
	<title>Login practica</title>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="logines.css">
</head>
<body>
	
	 <h2 class="h">Bienvenido a pollitos enfermeros</h2>
</form>
<form action="logins.php" method="POST">
		<h1>Inicar seccion</h1>
<div class="e">
	<input type="email" name="email" placeholder="Email">
</div>

<div class="p">
	<input type="password" name="pass" placeholder="Password">
</div>

<div class="b">
	<input type="submit" name="Login" value="Iniciar Seccion"> 
</div>

<div class="a">
	<input class="r" type="submit" name="Register" value="Registrate" formaction="reg.php">  
</div>
<p class="z">Lorem ipsum dolor sit amet, consectetur adipisicing elit sed do eiusmod
tempor incididunt ut.</p>
<?php 
        include("logins.php");
        ?>
</body>
</html>