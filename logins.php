<?php 

include("conexion1.php");


if (isset($_POST['Login'])) {
	$email = trim($_POST['email']);
	$pass = trim($_POST['pass']);
	$query =mysqli_query($conec, "SELECT * FROM usuarios WHERE Email='$email' and password='$pass'");
	$nr = mysqli_num_rows($query);



	if ($nr==1) {
		echo "<script>window.location='principal.php'</script>";
	}
	else{	
		echo "<script> alert('usuario no exite $email'); window.location='login.php'</script>";
	}
	
}

//registro
if (isset($_POST['register'])) {

    if (strlen($_POST['name']) >= 1 && strlen($_POST['apellido']) >= 1 && strlen($_POST['email']) >= 1 && strlen($_POST['tel'])>= 1 && strlen($_POST['password']))
    {

	    $name = trim($_POST['name']);
	    $apellido = trim($_POST['apellido']);
	    $email = trim($_POST['email']);
	    $fereg = date("d/m/y");
		$tel = trim($_POST['tel']);
		$password = trim($_POST['password']);

	   $consulta = "INSERT INTO usuarios(Nombre, Apellido, Email,freg, telefono, password) VALUES ('$name','$apellido','$email','$fereg','$tel','$password')";

	   $resultado = mysqli_query($conec,$consulta);

	    if ($resultado) {
	    	?> 
	    	<h3 class="ok">¡Te haz registrado correctamente!</h3>
           <?php
	    } else {
	    	?> 
	    	<h3 class="bad">¡Ups! ha ocurrido un error</h3>
           <?php
	    }
    }   else {
	    	?> 
	    	<h3 class="bad">¡Por favor complee los campos!</h3>
           <?php
    }
}
?>