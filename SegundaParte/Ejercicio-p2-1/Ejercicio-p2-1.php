
<?php
$a = array( 0 => 'rojo',
    'sabor' => 'dulce',
    'forma' => 'redonda',
    'nombre' => 'manzana',
    4
);

?>

<?php
$a['color'] = 'rojo';
$a['sabor'] = 'dulce';
$a['forma'] = 'redonda';
$a['nombre'] = 'manzana';
$a[] = 4;


/*Los array son equivalentes , muestran el mismo resultado.
    cambian sus estructuras , el primer array se define en una sola expresion y otro se define por partes
    En el primer array no se le especifica la clave al valor (4) , se asigna automaticamente el valor 0 o el entero disponible. En el otro si se especifica */


?> 