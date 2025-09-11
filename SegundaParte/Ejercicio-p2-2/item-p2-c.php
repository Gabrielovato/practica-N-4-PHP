<?php
$matriz = array(5 => 1, 12 => 2);
$matriz[] = 56;
$matriz["x"] = 42; unset($matriz[5]); unset($matriz);  
//No va a tener salida porque se borra el contenido del array (matriz). Con la funcion unset

?> 