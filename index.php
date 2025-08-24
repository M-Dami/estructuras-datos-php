<?php

require __DIR__ ."/vendor/autoload.php";

Use Equipo\TareaLogicaEstructuraDatos\Exercises;

// Ejercicio 1: Invertir un array
$exercises = new Exercises();
$invertedArray = $exercises->reverseArray([2,3,4,5,6]);

// Ejercicio 2: Sumar numeros pares
$dataAddition = $exercises->additionPairs([1,2,3,4,5,6,7,8,9,10]);

// Ejercicio 3: Frecuencia de caracteres
$dataFrecuency = $exercises->frecuencyCharacters("Hola mundo hola mundo") ;

// Ejercicio 4: Problema de bucle anidado
$dataLoop = $exercises->piramidLoop(11);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estrucutura de datos</title>
</head>
<body>
    <h1>Lógica con estructuras de datos en PHP</h1>
    <div>
        <h3>Ejercicio 1: Invertir un array</h3>
        <p>
            Array original: <pre> <?= print_r($invertedArray['original']) ?> </pre>
        </p>
        <p>
            Array invertido: <pre> <?= print_r($invertedArray['inverted']) ?></pre>
        </p>
    </div>
    <div>
        <h3>Ejercicio 2: Sumar números pares</h3>
        <p>
            Array original: <pre> <?= print_r($dataAddition['original']) ?> </pre>
        </p>
        <p>
            Array numeros pares: <pre> <?= print_r($dataAddition['pairs']) ?></pre>
        </p>
        <p>
            Suma numeros pares: <pre> <?= $dataAddition['sumPairs'] ?></pre>
        </p>
    </div>
    <div>
        <h3>Ejercicio 3: Frecuencia de Caracteres</h3>
        <p>
            Cadena: <pre> <?= $dataFrecuency['original'] ?> </pre>
        </p>
        <p>
            Frecuencia de caracteres: <pre> <?= print_r($dataFrecuency['frequency']) ?></pre>
        </p>
    </div>
    <div>
        <h3>Ejercicio 4: Problema de bucle anidado</h3>
        <p>
            Piramide:<pre><?= $dataLoop ?></pre>
        </p>    
    </div>
</body>
</html>