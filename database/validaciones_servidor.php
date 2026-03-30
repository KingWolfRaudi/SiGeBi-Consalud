<?php
/**
 * Verifica si un número de Cédula de Identidad cumple con los patrones de rango, longitud y no tiene patrones simples.
 * Lógica idéntica a la de validaciones.js para replicar la validación de cliente en el servidor.
 * * @param string|int $cedula El valor ingresado para la cédula.
 * @return array Retorna un array con 'valido' (bool) y 'mensaje' (string).
 */
function validar_cedula_servidor($cedula, $nacionalidad) {
    // 1. Limpieza de datos: Solo nos quedamos con los dígitos (Replica: String(cedula).replace(/\D/g, ''))
    $ci_string = (string) preg_replace('/\D/', '', $cedula);
    $longitud = strlen($ci_string);

    // 2. Definición de Rangos y Longitud según nacionalidad
    if ($nacionalidad === 'V') {
        $min_ci = 2000000;
        $max_ci = 39999999;
    } elseif ($nacionalidad === 'E') {
        $min_ci = 80000000;
        $max_ci = 99999999;
    } else {
        return ['valido' => false, 'mensaje' => 'Nacionalidad inválida.'];
    }
    
    /* ------------------------------------------------------ */
    /* A. Validación de Longitud (7 u 8 dígitos) */
    /* ------------------------------------------------------ */
    if ($longitud < 7 || $longitud > 8) {
        // Mensaje unificado para incluir la longitud detectada (como en JS)
        return ['valido' => false, 'mensaje' => "Error de Longitud: La Cédula debe tener 7 u 8 dígitos, se detectaron {$longitud}."]; 
    }
    
    /* ------------------------------------------------------ */
    /* B. Validación de Contenido (solo dígitos) */
    /* ------------------------------------------------------ */
    // Aunque el paso 1 limpia, se verifica que solo contenga dígitos.
    if (!ctype_digit($ci_string)) {
        return ['valido' => false, 'mensaje' => "La Cédula solo puede contener dígitos numéricos."];
    }

    /* ------------------------------------------------------ */
    /* C. Validación de Rango Numérico */
    /* ------------------------------------------------------ */
    $ci_numero = (int)$ci_string;
    if ($ci_numero < $min_ci || $ci_numero > $max_ci) {
        return ['valido' => false, 'mensaje' => "Las cedulas {$nacionalidad} van de {$min_ci} hasta {$max_ci}."];
    }

/* ------------------------------------------------------ */
    /* D. DETECCIÓN DE PATRONES POTENCIALMENTE FALSOS */
    /* ------------------------------------------------------ */
    
    // 1. Patrones de Repetición Larga (4 o más dígitos idénticos consecutivos, ej. 7777)
    if (preg_match('/(.)\\1{3,}/', $ci_string)) {
        return ['valido' => false, 'mensaje' => "Patrón Falso (Repetición Larga): Contiene 4 o más dígitos idénticos consecutivos."];
    }

    // 2. Patrones de Repetición CORTA (Detecta repetición de 2 dígitos, ej. 12121212, o de 3 dígitos, ej. 123123)
    // El patrón (..)\\1{1,} busca cualquier par de dígitos (..) y ve si se repite al menos 1 vez.
    if (preg_match('/(..)\\1{1,}/', $ci_string)) {
        return ['valido' => false, 'mensaje' => "Patrón Falso (Repetición Corta): El CI repite un grupo de 2 o 3 dígitos (ej. 1212, 123123)."];
    }

    // 3. Patrones de Secuencia (Ascendente o Descendente simple, ej. 1234567)
    // Dejamos esta regla tal cual, pues es la que probablemente no capturó 31011011.
    $secuencias_falsas = [
        '1234567', '2345678', '3456789', 
        '9876543', '8765432', '7654321', 
        '12345678', '23456789',
        '98765432', '87654321'
    ];
    
    if (in_array($ci_string, $secuencias_falsas)) {
        return ['valido' => false, 'mensaje' => "Patrón Falso (Secuencia): El CI está compuesto por una secuencia simple de dígitos."];
    }

    // 4. Patrones Homogéneos (todos los dígitos son iguales, ej. 88888888)
    if (strlen(count_chars($ci_string, 3)) === 1) { 
        return ['valido' => false, 'mensaje' => "Patrón Falso (Homogéneo): La Cédula está compuesta por un único dígito repetido."]; 
    }
    
    // Si pasa todas las validaciones
    return ['valido' => true, 'mensaje' => "Cédula válida."];
}