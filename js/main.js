// Función para verificar la sesión usando AJAX
function checkSessionStatus() {
    $.ajax({
        url: '../php/check_session.php', // El endpoint PHP que devuelve el estado de la sesión
        method: 'GET',
        dataType: 'json', // Esperamos una respuesta JSON
        success: function(response) {
            if (response.logged_in === false) {
                // Si el servidor dice que no hay sesión, redirigir al login
                swal({
                    title: 'Sesión Expirada',
                    text: "Tu sesión ha expirado o ha sido cerrada.",
                    type: 'warning',
                    showConfirmButton: false,
                    timer: 2000 
                }, 
                function() {
                    window.location.href = '../index.html';
                });
            }
        },
        error: function(xhr, status, error) {
            console.error("Error al verificar la sesión:", status, error);
        }
    });
}

$(document).ready(function(){
    
    checkSessionStatus(); 
    setInterval(checkSessionStatus, 300000); 



    /*Mostrar ocultar menu principal*/
    $('.btn-menu').on('click', function(){
    	var navLateral=$('.navLateral');
    	var pageContent=$('.pageContent');
    	var navOption=$('.navBar-options');
    	if(navLateral.hasClass('navLateral-change')&&pageContent.hasClass('pageContent-change')){
    		navLateral.removeClass('navLateral-change');
    		pageContent.removeClass('pageContent-change');
    		navOption.removeClass('navBar-options-change');
    	}else{
    		navLateral.addClass('navLateral-change');
    		pageContent.addClass('pageContent-change');
    		navOption.addClass('navBar-options-change');
    	}
    });
    
    /*Salir del sistema*/
    $('.btn-exit').on('click', function(){
    	swal({
		  	title: '¿Quieres salir del sistema?',
		 	text: "Estás apunto de cerrar sesión y salir del sistema, ¿estás de acuerdo?",
		  	type: 'warning',
		  	showCancelButton: true,
		  	confirmButtonText: 'Si, salir',
            cancelButtonText: 'Cancelar',
		  	closeOnConfirm: false
		},
		function(isConfirm) {
		  	if (isConfirm) {
		    	window.location='../php/logout.php';
		  	}
		});
    });
    
    /*Mostrar y ocultar submenus*/
    $('.btn-subMenu').on('click', function(){
    	var subMenu=$(this).next('ul');
    	var icon=$(this).children("span");
    	if(subMenu.hasClass('sub-menu-options-show')){
    		subMenu.removeClass('sub-menu-options-show');
    		icon.addClass('zmdi-chevron-left').removeClass('zmdi-chevron-down');
    	}else{
    		subMenu.addClass('sub-menu-options-show');
    		icon.addClass('zmdi-chevron-down').removeClass('zmdi-chevron-left');
    	}
    });


    function filtrarUsuarios() {
        var rolSeleccionado = $('#filtroRol').val();
        var ubicacionSeleccionada = $('#filtroUbicacion').val();

        // Recorremos cada item de la lista de usuarios
        $('#lista-usuarios .mdl-list__item').each(function(){
            var rolUsuario = $(this).data('rol');
            var ubicacionUsuario = $(this).data('ubicacion');

            var mostrar = true;

            // Comprobamos el filtro de rol
            if (rolSeleccionado && rolUsuario !== rolSeleccionado) {
                mostrar = false;
            }

            // Comprobamos el filtro de ubicación
            if (ubicacionSeleccionada && ubicacionUsuario !== ubicacionSeleccionada) {
                mostrar = false;
            }

            // Mostramos u ocultamos el elemento y su divisor
            if (mostrar) {
                $(this).show();
                $(this).next('.divider-menu-h').show(); 
            } else {
                $(this).hide();
                $(this).next('.divider-menu-h').hide(); 
            }
        });
    }

    $('#filtroRol, #filtroUbicacion').on('change', function(){
        filtrarUsuarios();
    });
    
    /* Gestión del Formulario de Ingreso de Bienes Nacionales*/
    $('#form-new-bien').on('submit', function(e) {
        e.preventDefault();

        // Muestra una alerta de carga mientras se procesa
        swal({
            title: 'Procesando...',
            text: 'Espere un momento mientras se guarda el Bien.',
            type: 'info',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        // FormData es necesario para enviar archivos (multipart/form-data)
        var formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'), 
            type: 'POST',
            data: formData,

            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json',
            
            success: function(response) {
                if (response.success) {
                    swal({
                        title: '¡Éxito!',
                        text: response.message,
                        type: 'success',
                        confirmButtonText: 'Aceptar'
                    }, function() {
                        // Redirigir o recargar la página para ver la lista actualizada
                        window.location.reload(); 
                        // O limpiar el formulario: $('#form-new-bien')[0].reset();
                    });
                } else {
                    swal({
                        title: 'Error de Registro',
                        text: response.message,
                        type: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            error: function(xhr, status, error) {
                swal({
                    title: 'Error de Conexión',
                    text: 'Ocurrió un error al intentar comunicar con el servidor: ' + error,
                    type: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });

    // ----------- INICIO: LÓGICA DE FILTRADO DE BIENES -----------
    
    // Esta variable global debe haber sido definida en bienes.html (Paso 1)
    if (typeof categoriaSeleccionada !== 'undefined' && categoriaSeleccionada) {
        
        var selectElement = $('#filtroCategoria');
        
        // 1. Selecciona la opción en el <select> si la variable tiene un valor
        selectElement.val(categoriaSeleccionada);
        
        // 2. Necesario para que Material Design Lite (MDL) actualice el estilo del select
        selectElement.closest('.mdl-textfield').addClass('is-dirty'); 
        
        // Opcional: También activa el Ripple Effect si es necesario
        if (selectElement.parent().hasClass('mdl-js-select')) {
             selectElement.parent()[0].MaterialTextfield.checkDirty();
        }
    }
}); 

(function($){
    $(window).on("load",function(){
        $(".NotificationArea, .pageContent").mCustomScrollbar({
            theme:"dark-thin",
            scrollbarPosition: "inside",
            autoHideScrollbar: true,
            scrollButtons:{ enable: true }
        });
        $(".navLateral-body").mCustomScrollbar({
            theme:"light-thin",
            scrollbarPosition: "inside",
            autoHideScrollbar: true,
            scrollButtons:{ enable: true }
        });
    });
})(jQuery);


/* -------------------------------------------------------------------------- */
/* FUNCIÓN PARA EL REGISTRO DE ASIGNACIÓN DE BIENES (AJAX + VALIDACIÓN CI) */
/* -------------------------------------------------------------------------- */
$('#formAsignacionBien').on('submit', function(e) {
    e.preventDefault();
    
    // Asumo que 'validarCedula' está disponible globalmente desde validaciones.js
    if (typeof validarCedula !== 'function') {
        console.error("Error: La función validarCedula() no está definida. Asegúrate de que validaciones.js se carga correctamente.");
        swal("Error Fatal", "No se encontró el script de validación de Cédula.", "error");
        return false;
    }
    
    // --- 1. VALIDACIÓN DE CÉDULA ---
    const ciInput = $('#usuario_ci').val();
    const validacion = validarCedula(ciInput); 

    if (!validacion.valido) {
        swal({
            title: "Error de Validación de Cédula",
            text: validacion.mensaje,
            type: "error",
            confirmButtonText: "Entendido"
        });
        return false;
    }
    
    // --- 2. VALIDACIONES ADICIONALES ---
    if (!$('#ubicacion_id').val()) {
         swal({ title: "Error de Validación", text: "Debe seleccionar un Departamento de la lista.", type: "error", confirmButtonText: "Entendido" });
        return false;
    }
    if (!$('#asignacion_fecha').val()) {
         swal({ title: "Error de Validación", text: "Debe ingresar una fecha de asignación.", type: "error", confirmButtonText: "Entendido" });
        return false;
    }

    // --- 3. ENVÍO DE FORMULARIO CON SWEETALERT2 + AJAX ---
    const form = $(this);
    const formData = new FormData(this); 

    swal({
        title: "¿Estás seguro?",
        text: "Estás a punto de asignar un bien nacional a un usuario. ¿Deseas continuar?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#5cb85c",
        confirmButtonText: "Sí, Asignar",
        cancelButtonText: "Cancelar",
        closeOnConfirm: false
    }, function() {
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false, 
            contentType: false, 
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    swal({
                        title: "¡Éxito!",
                        text: response.message,
                        type: "success",
                        confirmButtonText: "Aceptar"
                    }, function() {
                        form[0].reset(); 
                        // Opcional: window.location.reload(); 
                    });
                } else {
                    swal("Error", response.message, "error");
                }
            },
            error: function(xhr) {
                swal("Error de Servidor", "Ocurrió un error al procesar la solicitud. Intente nuevamente.", "error");
                console.error("Error AJAX:", xhr.responseText);
            }
        });
    });
});

/* -------------------------------------------------------------------------- */
/* FUNCIÓN PARA EL REGISTRO DE ASIGNACIÓN DE BIENES (AJAX + VALIDACIÓN CI) */
/* -------------------------------------------------------------------------- */
$('#formAsignacionBien').on('submit', function(e) {
    e.preventDefault();
    
    // Asumo que 'validarCedula' está disponible globalmente desde validaciones.js
    if (typeof validarCedula !== 'function') {
        console.error("Error: La función validarCedula() no está definida. Asegúrate de que validaciones.js se carga correctamente.");
        swal("Error Fatal", "No se encontró el script de validación de Cédula.", "error");
        return false;
    }
    
    // --- 1. VALIDACIÓN DE CÉDULA ---
    const ciInput = $('#usuario_ci').val();
    const validacion = validarCedula(ciInput); 

    if (!validacion.valido) {
        swal({
            title: "Error de Validación de Cédula",
            text: validacion.mensaje,
            type: "error",
            confirmButtonText: "Entendido"
        });
        return false;
    }
    
    // --- 2. VALIDACIONES ADICIONALES ---
    // Verificar que el campo bien_serie no esté vacío
    if (!$('#bien_serie').val()) {
        swal({ title: "Error de Validación", text: "Debe ingresar la Serie del Bien Nacional.", type: "error", confirmButtonText: "Entendido" });
        return false;
    }
    
    if (!$('#ubicacion_id').val()) {
         swal({ title: "Error de Validación", text: "Debe seleccionar un Departamento de la lista.", type: "error", confirmButtonText: "Entendido" });
        return false;
    }
    if (!$('#asignacion_fecha').val()) {
         swal({ title: "Error de Validación", text: "Debe ingresar una fecha de asignación.", type: "error", confirmButtonText: "Entendido" });
        return false;
    }

    // --- 3. ENVÍO DE FORMULARIO CON SWEETALERT2 + AJAX ---
    const form = $(this);
    const formData = new FormData(this); 

    swal({
        title: "¿Estás seguro?",
        text: "Estás a punto de asignar/reasignar un bien nacional a un usuario. ¿Deseas continuar?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#5cb85c",
        confirmButtonText: "Sí, Asignar",
        cancelButtonText: "Cancelar",
        closeOnConfirm: false
    }, function() {
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: formData,
            processData: false, 
            contentType: false, 
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    swal({
                        title: "¡Éxito!",
                        text: response.message,
                        type: "success",
                        confirmButtonText: "Aceptar"
                    }, function() {
                        form[0].reset(); 
                        // Opcional: window.location.reload(); 
                    });
                } else {
                    swal("Error", response.message, "error");
                }
            },
            error: function(xhr) {
                swal("Error de Servidor", "Ocurrió un error al procesar la solicitud. Intente nuevamente.", "error");
                console.error("Error AJAX:", xhr.responseText);
            }
        });
    });
});
// FIN DE LA LÓGICA DE REGISTRO DE ASIGNACIÓN