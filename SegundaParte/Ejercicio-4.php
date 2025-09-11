

<?php

$mensaje = "";

function comprobar_nombre_usuario($nombre_usuario){

    //compruebo que el tamaño del string sea válido.

    if (strlen($nombre_usuario)<3 || strlen($nombre_usuario)>20){
        return false;  
    }

    //compruebo que los caracteres sean los permitidos

    $permitidos = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-_";
    for ($i=0; $i<strlen($nombre_usuario); $i++) {
        if (strpos($permitidos, substr($nombre_usuario,$i,1))===false) {
        return false;
        }
    }
    return true; 

} 

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre_usuario = $_POST['nombre'];

    //LLamo a la funcion
    $resultado = comprobar_nombre_usuario($nombre_usuario);

    //validamos resultado de la funcion
    if($resultado){
        $mensaje = "Es valido, $nombre_usuario ";
    }else {
        $mensaje = "No es valido, $nombre_usuario ";
    }
}

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="Ejercicio-4.php" method="POST">
        Nombre : <input type="text" name="nombre" id="nombre" required> <br>
        <input type="submit" value="Enviar">
    </form>
    <p><?php echo $mensaje ?></p>
    
</body>
</html>









