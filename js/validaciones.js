/* -------------------------------------------------------------------------- */
/* FUNCIÓN DE VALIDACIÓN DE CÉDULA/CI (Detección de Patrones Simples) */
/* -------------------------------------------------------------------------- */
/**
 * Verifica si una Cédula de Identidad cumple con los patrones de rango, longitud y no tiene patrones simples.
 * @param {string|number} cedula El valor ingresado para la cédula.
 * @param {string} nacionalidad La nacionalidad ('V' para Venezolano, 'E' para Extranjero).
 * @returns {object} { valido: boolean, mensaje: string }
 */
function validarCedula(cedula, nacionalidad) {
    // 1. Limpieza de datos: Solo nos quedamos con los dígitos
    const ciString = String(cedula).replace(/\D/g, '');
    const longitud = ciString.length;

    // 2. Definición de Rangos y Longitud según nacionalidad
    let minCI, maxCI;
    if (nacionalidad === 'V') {
        minCI = 2000000;
        maxCI = 39999999;
    } else if (nacionalidad === 'E') {
        minCI = 80000000;
        maxCI = 99999999;
    } else {
        return {
            valido: false,
            mensaje: "Nacionalidad inválida."
        };
    }

    // A. Validación de Longitud (7 u 8 dígitos)
    if (longitud < 7 || longitud > 8) {
        return {
            valido: false,
            mensaje: `Error de Longitud: La Cédula debe tener 7 u 8 dígitos, se detectaron ${longitud}.`
        };
    }

    // B. Validación de Contenido (solo dígitos)
    if (!/^\d+$/.test(ciString)) {
        return {
            valido: false,
            mensaje: "La Cédula solo puede contener dígitos numéricos."
        };
    }

    // C. Validación de Rango
    const ciNumero = parseInt(ciString, 10);
    if (ciNumero < minCI || ciNumero > maxCI) {
        return {
            valido: false,
            mensaje: `Las cedulas ${nacionalidad} van de ${minCI} hasta ${maxCI}.`
        };
    }

    // D. Detección de Patrones Falsos Simples

    // D1. Patrón Homogéneo (e.g., 11111111)
    if (new RegExp(`^${ciString[0]}{${longitud}}$`).test(ciString)) {
        return { 
            valido: false, 
            mensaje: "Patrón Falso (Homogéneo): La Cédula está compuesta por un único dígito repetido (ej. 11111111)." 
        };
    }
    
    // **NUEVAS REGLAS AGREGADAS**

    // D2. Patrón Secuencial Ascendente o Descendente (ej: 1234567, 7654321)
    let isAscending = true;
    let isDescending = true;
    for (let i = 0; i < longitud - 1; i++) {
        const current = parseInt(ciString[i]);
        const next = parseInt(ciString[i + 1]);
        if (next !== current + 1) {
            isAscending = false;
        }
        if (next !== current - 1) {
            isDescending = false;
        }
    }
    if (isAscending || isDescending) {
        return { 
            valido: false, 
            mensaje: "Patrón Falso (Secuencial): La Cédula es una secuencia simple (ascendente o descendente, ej. 12345678)." 
        };
    }

    // D3. Patrón de Repetición de Bloque de 2 (ej: 12121212)
    if (longitud >= 4 && /^(\d{2})\1+$/.test(ciString)) {
        return {
            valido: false,
            mensaje: "Patrón Falso (Repetición de Bloque): La Cédula repite un bloque de 2 dígitos (ej. 12121212)."
        };
    }

    // D4. Patrón de Repetición de Bloque de 3 (ej: 12312312)
    if (longitud >= 6 && /^(\d{3})\1+/.test(ciString)) {
        return {
            valido: false,
            mensaje: "Patrón Falso (Repetición de Bloque): La Cédula repite un bloque de 3 dígitos (ej. 123123)."
        };
    }

    // D5. Patrón de Cuatro o más dígitos idénticos consecutivos (ej: 12344445)
    // Esto es más estricto que el D1 y atrapa secuencias parciales.
    if (/(.)\1{3,}/.test(ciString)) {
         return {
            valido: false,
            mensaje: "Patrón Falso (Repetición Parcial): La Cédula contiene 4 o más dígitos idénticos consecutivos (ej. 4444)."
        };
    }
    
    // Si pasa todas las validaciones
    return { valido: true, mensaje: "Cédula válida." };
}

/* -------------------------------------------------------------------------- */
/* INTEGRACIÓN AL FORMULARIO (SiGeBiNac usa jQuery y SweetAlert2) */
/* -------------------------------------------------------------------------- */

/* -------------------------------------------------------------------------- */
/* FUNCIÓN DE VALIDACIÓN DE NOMBRE DE UBICACIÓN (solo letras y espacios) */
/* -------------------------------------------------------------------------- */
function validarNombreUbicacion(nombre) {
    return /^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/.test(nombre);
}

/* -------------------------------------------------------------------------- */
/* FUNCIÓN DE VALIDACIÓN DE PISO (solo números entre 1 y 10) */
/* -------------------------------------------------------------------------- */
function validarPiso(piso) {
    const pisoNum = Number(piso);
    return Number.isInteger(pisoNum) && pisoNum >= 1 && pisoNum <= 10;
}

$(document).ready(function() {
    /* Validación al enviar el formulario de creación de usuario */
    $('form[action="../php/controllers/registro_usuario.php"]').on('submit', function(e) {
        const formAction = $(this).find('input[name="action"]').val();

        if (formAction === 'crear_usuario') {
            const ciInput = $(this).find('input[name="usuario_ci"]').val();
            const nacInput = $(this).find('select[name="usuario_ci_nac"]').val();
            const validacion = validarCedula(ciInput, nacInput); // Llamado a la función con nacionalidad

            if (!validacion.valido) {
                e.preventDefault(); // Detener el envío del formulario

                // Mostrar alerta con SweetAlert2 (asumiendo que lo estás usando)
                swal({
                    title: "Error de Validación de Cédula",
                    text: validacion.mensaje,
                    type: "error",
                    confirmButtonText: "Entendido"
                });

                return false;
            }
        }
    });

    /* Validación al enviar el formulario de creación de usuario común */
    $('form[action="../php/controllers/registro_usuario_comun.php"]').on('submit', function(e) {
        const formAction = $(this).find('input[name="action"]').val();

        if (formAction === 'crear_usuario_comun') {
            const ciInput = $(this).find('input[name="usuario_ci"]').val();
            const nacInput = $(this).find('select[name="usuario_ci_nac"]').val();
            const validacion = validarCedula(ciInput, nacInput); // Llamado a la función con nacionalidad

            if (!validacion.valido) {
                e.preventDefault(); // Detener el envío del formulario

                // Mostrar alerta con SweetAlert2 (asumiendo que lo estás usando)
                swal({
                    title: "Error de Validación de Cédula",
                    text: validacion.mensaje,
                    type: "error",
                    confirmButtonText: "Entendido"
                });

                return false;
            }
        }
    });

    /* Validación al enviar el formulario de actualización de usuario */
    $('form[action="../php/controllers/update_usuario.php"]').on('submit', function(e) {
        const ciInput = $(this).find('input[name="usuario_ci"]').val();
        const nacInput = $(this).find('select[name="usuario_ci_nac"]').val();
        const validacion = validarCedula(ciInput, nacInput); // Llamado a la función con nacionalidad

        if (!validacion.valido) {
            e.preventDefault(); // Detener el envío del formulario

            // Mostrar alerta con SweetAlert2 (asumiendo que lo estás usando)
            swal({
                title: "Error de Validación de Cédula",
                text: validacion.mensaje,
                type: "error",
                confirmButtonText: "Entendido"
            });

            return false;
        }
    });

    /* Validación al enviar el formulario de actualización de usuario común */
    $('form[action="../php/controllers/update_usuario_comun.php"]').on('submit', function(e) {
        const ciInput = $(this).find('input[name="usuario_ci"]').val();
        const nacInput = $(this).find('select[name="usuario_ci_nac"]').val();
        const validacion = validarCedula(ciInput, nacInput); // Llamado a la función con nacionalidad

        if (!validacion.valido) {
            e.preventDefault(); // Detener el envío del formulario

            // Mostrar alerta con SweetAlert2 (asumiendo que lo estás usando)
            swal({
                title: "Error de Validación de Cédula",
                text: validacion.mensaje,
                type: "error",
                confirmButtonText: "Entendido"
            });

            return false;
        }
    });

	/* Validación al enviar el formulario de creación de nueva ubicación */
	$('form[action="../php/controllers/registro_ubicacion.php"]').on('submit', function(e) {
		const nombre = $(this).find('input[name="ubicacion_nombre"]').val();
		const piso = $(this).find('input[name="ubicacion_piso"]').val();

		if (!validarNombreUbicacion(nombre)) {
			e.preventDefault();
			swal({
				title: "Error en Nombre de Ubicación",
				text: "El nombre de la ubicación debe contener solo letras y espacios.",
				type: "error",
				confirmButtonText: "Entendido"
			});
			return false;
		}

		if (!validarPiso(piso)) {
			e.preventDefault();
			swal({
				title: "Error en Piso",
				text: "El piso debe ser un número entre 1 y 10.",
				type: "error",
				confirmButtonText: "Entendido"
			});
			return false;
		}
	});

	/* Validación al enviar el formulario de actualización de ubicación */
	$('form[action="../php/controllers/update_ubicacion.php"]').on('submit', function(e) {
		const nombre = $(this).find('input[name="ubicacion_nombre"]').val();

		if (!validarNombreUbicacion(nombre)) {
			e.preventDefault();
			swal({
				title: "Error en Nombre de Ubicación",
				text: "El nombre de la ubicación debe contener solo letras y espacios.",
				type: "error",
				confirmButtonText: "Entendido"
			});
			return false;
		}
	});
});
