

<?php

//Sus salidas son equivalentes aunque su sintaxis sea diferente.

$i = 1;
while ($i <= 10) {
    print $i++;
}

?>


<?php

$i = 1;
while ($i <= 10):
    print $i;
    $i++;
endwhile;

?>

<?php

$i = 0;
do {
    print ++$i;
} while ($i<10);

?>

