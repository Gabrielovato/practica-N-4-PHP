<?php


// Funcion
function doble($i) {  //Parametro ($i)
    return $i*2;      // Operadores , multiplicidad (*)
}


// Variables
$a = TRUE;  // boolean
$b = "xyz"; // string
$c = 'xyz';
$d = 12;  //int

echo gettype($a); //  gettype : devuelve tipo de dato de la variable (devuelve boolean)
echo gettype($b); // (string)
echo gettype($c); // (string)
echo gettype($d); // (int)

if (is_int($d)) { // is_int : Funcion que retorna bolean si su parametro es int.
    $d += 4;      // operador de asignacion y suma (+=)
}

if (is_string($a)) {  // is_string : Funcion que retorna bolean si su parametro es string.
    echo "Cadena: $a"; // echo : Muestra una o mas cadena de texto o contenido de variables.
}

$d = $a ? ++$d : $d*3;  // Operador ternario (?) , ++$d incrementa en 1 la variable antes de usarla 
$f = doble($d++);       // Se le asigna a variable f valor que retorna la funcion 'doble' , se le manda como parametro el valor d
$g = $f += 10;          // se le incrementa el mismo valor a las variables g y f 

echo $a, $b, $c, $d, $f , $g;   // Muestra todos los valores finales de las variables 
                                // la salida por pantalla es "booleanstringstringinteger1xyzxyz184444"


?>