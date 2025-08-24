<?php

namespace Equipo\TareaLogicaEstructuraDatos;

class Exercises {
    // Ejercicio 1: Metodo para invertir un array
    public function reverseArray(array $numbers) {
        $arrayNumbers = $numbers;

        $invertArray = array();
        $cantElements = count($arrayNumbers);
        // Recorrer el array desde el final hasta el principio
        for ($i = $cantElements - 1; $i >= 0; $i--) {
            $invertArray[] = $arrayNumbers[$i];
        }

        return  [
            'original' => $arrayNumbers,
            'inverted' => $invertArray
        ];
    }

    // Ejercicio 2: Metodo para sumar numeros pares
    public function additionPairs(array $numbers) {
        // Inicializar la variable de suma
        $sumPairs = 0;
        $pairNumbers = [];

        // Recorrer el array
        foreach ($numbers as $number) {
            // Verificar si el numero es par
            if ($number % 2 == 0) {
                $sumPairs += $number;
                $pairNumbers[] = $number;
            }
        }

        return [
            'original' => $numbers,
            'pairs' => $pairNumbers,
            'sumPairs' => $sumPairs
        ];
    }

    // Ejercicio 3: Metodo para contar la frecuencia de caracteres
    public function frecuencyCharacters(string $text) {
        $charFrequency = [];
        $cleanText = strtolower(trim($text));
        $length = strlen($cleanText);

        // Recorrer cada caracter en el string
        for ($i = 0; $i < $length; $i++) {
            $char = $cleanText[$i];
            // Verificar si el caracter ya esta en el array
            if (array_key_exists($char, $charFrequency)) {
                $charFrequency[$char]++;
            } else {
                // inicializar en 1
                $charFrequency[$char] = 1;
            }
        }

        return [
            'original' => $text,
            'frequency' => $charFrequency
        ];
    }

    // Ejercicio 4: Metodo para crear una piramide con bucles anidados
    public function piramidLoop($rows) {
       $piaramid = "";

        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $rows - $i; $j++) {
               $piaramid .= " ";
            }

            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                $piaramid .= "*";
            }

            $piaramid .= "<br>";
        }

        return $piaramid;
    }
}
?>