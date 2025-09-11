<?php

//son equivalentes

$i = 0;

if ($i == 0) {
    print "i equals 0";
} elseif ($i == 1) {      
    print "i equals 1";
} elseif ($i == 2) {
    print "i equals 2";
}

//esta estructura utiliza if y elseif , elseif se utiliza para ejecutura codigo adicional si la condicion inicial (if) no se cumple.

?>

<?php

switch ($i) {
    case 0:
    print "i equals 0";
    break;
    case 1:
    print "i equals 1";
    break;
    case 2:
    print "i equals 2";
    break;
}

// switch permite ejecutar diferentes funciones o bloques de codigo segun el valor del parametro.

?>