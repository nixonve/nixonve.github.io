<!DOCTYPE html>
<html>
<head>
	<title>Registrar usuario</title>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="estilo1.css">
</head>
<body>
    <form method="post">
    	<h1 class="r">¡Formulario de prueba!</h1>
        
    	<input type="text" name="name" placeholder="Nombre">
    	<input type="text" name="apellido" placeholder="Apellido">
    	<input type="email" name="email" placeholder="Email">
        <input type="tel" name="tel" placeholder="Telefono">
        <input type="password" name="password" placeholder="Password">

    	<input type="submit" name="register">
        <div class="x">
        <input type="submit" name="leave" value="Regresar" formaction="index.php" >
    </div>
    </form>
        <?php 
        include("logins.php");
        ?>
</body>
</html>