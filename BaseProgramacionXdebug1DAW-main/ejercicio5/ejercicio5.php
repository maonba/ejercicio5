<?php

class Matrix {

    public $filas;
    public $columnas;
    public $elementos;

    // Constructor
    public function __construct($filas, $columnas) {
        $this->filas = $filas;
        $this->columnas = $columnas;
        $this->elementos = [];

        for ($i = 0; $i < $filas; $i++) {
            for ($j = 0; $j < $columnas; $j++) {
                $this->elementos[$i][$j] = 0;
            }
        }
    }

    public function getFilas() {
        return $this->filas;
    }

    public function getColumnas() {
        return $this->columnas;
    }

    public function setElemento($i, $j, $valor) {
        $this->elementos[$i][$j] = $valor;
    }

    public function rellenar() {
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $this->columnas; $j++) {
                $this->elementos[$i][$j] = rand(1, 9);
            }
        }
    }

    public function mostrar() {
        echo "<table border='1' cellpadding='10'>";

        for ($i = 0; $i < $this->filas; $i++) {
            echo "<tr>";

            for ($j = 0; $j < $this->columnas; $j++) {
                echo "<td>" . $this->elementos[$i][$j] . "</td>";
            }

            echo "</tr>";
        }

        echo "</table>";
    }

    public function sumar($otra) {

        if ($this->filas != $otra->filas ||
            $this->columnas != $otra->columnas) {
            return false;
        }

        $resultado = new Matrix($this->filas, $this->columnas);

        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $this->columnas; $j++) {
                $resultado->elementos[$i][$j] =
                    $this->elementos[$i][$j] + $otra->elementos[$i][$j];
            }
        }

        return $resultado;
    }

    public function multiplicar($otra) {

        if ($this->columnas != $otra->filas) {
            return false;
        }

        $resultado = new Matrix($this->filas, $otra->columnas);

        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $otra->columnas; $j++) {

                $suma = 0;

                for ($k = 0; $k < $this->columnas; $k++) {
                    $suma += $this->elementos[$i][$k] *
                             $otra->elementos[$k][$j];
                }

                $resultado->elementos[$i][$j] = $suma;
            }
        }

        return $resultado;
    }
}

$matriz1 = new Matrix(2, 3);
$matriz2 = new Matrix(2, 3);

$matriz1->rellenar();
$matriz2->rellenar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5 - Matrices</title>
</head>
<body>

<h1>Ejercicio 5: Matrices</h1>

<h2>Primera matriz</h2>
<?php $matriz1->mostrar(); ?>

<h2>Segunda matriz</h2>
<?php $matriz2->mostrar(); ?>

<h2>Suma de matrices</h2>

<?php
$suma = $matriz1->sumar($matriz2);

if ($suma == false) {
    echo "Arrays cannot be added";
} else {
    $suma->mostrar();
}
?>

<h2>Multiplicación de matrices</h2>

<?php
$multiplicacion = $matriz1->multiplicar($matriz2);

if ($multiplicacion == false) {
    echo "Arrays cannot be multiplied";
} else {
    $multiplicacion->mostrar();
}
?>

</body>
</html>
