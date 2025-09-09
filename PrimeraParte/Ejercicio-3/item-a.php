<html>
<head><title>EJERCICIO 3</title></head>
<body>
<?php
    echo "<table width = 90% border = '1' >";
    $row = 5;
    $col = 2;
    for ($r = 1; $r <= $row; $r++) {
        echo "<tr>";
        for ($c = 1; $c <= $col;$c++) {
            echo "<td>&nbsp;</td>\n";
        } echo "</tr>\n";
    }
    echo "</table>\n";

    //bloque de codigo que permite crear una tabla a partir de una iteracion for. La tabla tiene la dimension de 5 filas y 2 columnas.
?>
</body></html>