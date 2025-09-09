<?php

echo "El $flor $color \n";
include 'datos.php';
echo " El $flor $color";


// El primer echo no se muestra porque no estan inicializadas las variables que estan en datos.php , esto sucede porque esta antes del include. En la consola produce un aviso.
// Luego el siguiente echo , muestra la salida correcta "el claval blanco" , gracias al include.

?> 