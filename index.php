<?php
header('Content-Type: text/html; charset=utf-8');

/**
 * -------------------------------------------------------------------------
 * Problema 1: Serie Fibonacci
 * -------------------------------------------------------------------------
 * Genera los primeros 'n' términos de la serie Fibonacci.
 *
 * @param int $n El número de términos a generar.
 * @return array Un arreglo con los 'n' términos de la serie.
 */
function generarFibonacci($n) {
    // Si n es 0 o menos, regresamos un arreglo vacío.
    if ($n <= 0) {
        return [];
    }

    // Si n es 1, solo regresamos el primer término [0].
    if ($n == 1) {
        return [0];
    }

    // Iniciamos la serie con los dos primeros números.
    $serie = [0, 1];

    // Usamos un bucle 'for' para calcular los términos restantes.
    for ($i = 2; $i < $n; $i++) {
        $siguienteTermino = $serie[$i - 1] + $serie[$i - 2];
        $serie[] = $siguienteTermino;
    }

    // Devolvemos la serie completa.
    return $serie;
}


/**
 * -------------------------------------------------------------------------
 * Problema 2: Números Primos
 * -------------------------------------------------------------------------
 * Determina si un número dado es primo.
 *
 * @param int $numero El número a verificar.
 * @return bool True si es primo, False si no lo es.
 */
function esPrimo($numero) {
    // Los números menores o iguales a 1 no son primos.
    if ($numero <= 1) {
        return false;
    }

    // El 2 es el único número primo que es par.
    if ($numero == 2) {
        return true;
    }

    // Si el número es par y mayor que 2, no es primo.
    if ($numero % 2 == 0) {
        return false;
    }

    // Usamos un bucle 'for' para comprobar divisores impares.
    $limite = sqrt($numero);
    for ($i = 3; $i <= $limite; $i += 2) {
        if ($numero % $i == 0) {
            return false;
        }
    }

    // Si el bucle termina sin encontrar divisores, el número es primo.
    return true;
}


/**
 * -------------------------------------------------------------------------
 * Problema 3: Palíndromos
 * -------------------------------------------------------------------------
 * Determina si una cadena de texto es un palíndromo.
 *
 * @param string $cadena La cadena a verificar.
 * @return bool True si es palíndromo, False si no lo es.
 */
function esPalindromo($cadena) {
    
    // Convertir a minúsculas (usamos mb_strtolower para UTF-8).
    $cadenaNormalizada = mb_strtolower($cadena, 'UTF-8');
    
    // Quitar acentos
    $originales = ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'];
    $reemplazos = ['a', 'e', 'i', 'o', 'u', 'u', 'n'];
    $cadenaNormalizada = str_replace($originales, $reemplazos, $cadenaNormalizada);
    
    $cadenaLimpia = preg_replace('/[^a-z0-9]/', '', $cadenaNormalizada);
    
    // Obtener la versión invertida de la cadena limpia.
    $cadenaReversa = strrev($cadenaLimpia);
    
    // Comparar la cadena limpia con su versión invertida.
    // Si son idénticas, es un palíndromo.
    return $cadenaLimpia === $cadenaReversa;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Ejercicios PHP</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        h1 { color: #333; }
        h2 { color: #555; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        code { background-color: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>Resultados de los Ejercicios de Lógica</h1>

    <h2>1. Serie Fibonacci</h2>
    <p>
        Generando los primeros 10 términos de Fibonacci:
        <?php
            $n_fibonacci = 10;
            $resultado_fib = generarFibonacci($n_fibonacci);
            // Usamos implode() para unir los elementos del array con una coma.
            echo "<strong>" . implode(", ", $resultado_fib) . "</strong>";
        ?>
    </p>

    <h2>2. Números Primos</h2>
    <p>
        Verificando si el número 7 es primo:
        <strong><?php echo esPrimo(7) ? 'Verdadero (Sí es primo)' : 'Falso (No es primo)'; ?></strong>
    </p>
    <p>
        Verificando si el número 10 es primo:
        <strong><?php echo esPrimo(10) ? 'Verdadero (Sí es primo)' : 'Falso (No es primo)'; ?></strong>
    </p>
    <p>
        Verificando si el número 29 es primo:
        <strong><?php echo esPrimo(29) ? 'Verdadero (Sí es primo)' : 'Falso (No es primo)'; ?></strong>
    </p>

    <h2>3. Palíndromos</h2>
    <p>
        Verificando si "Oso" es palíndromo:
        <strong><?php echo esPalindromo("Oso") ? 'Verdadero (Sí es)' : 'Falso (No es)'; ?></strong>
    </p>
    <p>
        Verificando si "Hola Mundo" es palíndromo:
        <strong><?php echo esPalindromo("Hola Mundo") ? 'Verdadero (Sí es)' : 'Falso (No es)'; ?></strong>
    </p>
    <p>
        Verificando si "Dábale arroz a la zorra el abad" es palíndromo:
        <strong><?php echo esPalindromo("Dábale arroz a la zorra el abad") ? 'Verdadero (Sí es)' : 'Falso (No es)'; ?></strong>
    </p>
    <p>
        Verificando si "A man, a plan, a canal: Panama" es palíndromo:
        <strong><?php echo esPalindromo("A man, a plan, a canal: Panama") ? 'Verdadero (Sí es)' : 'Falso (No es)'; ?></strong>
    </p>

</body>
</html>