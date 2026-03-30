<?php
function mostrarAlerta() {
	if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])) {
	    $alert_type = $_SESSION['alert_type'];
	    $alert_message = $_SESSION['alert_message'];
	
	    unset($_SESSION['alert_type']);
	    unset($_SESSION['alert_message']);
	
	    echo "<script>
	        document.addEventListener('DOMContentLoaded', function() {
	            swal({
	                title: '" . ($alert_type === 'success' ? 'Éxito' : 'Error') . "',
	                text: '" . addslashes($alert_message) . "',
	                type: '" . $alert_type . "',
	                confirmButtonText: 'Aceptar'
	            });
	        });
	    </script>";
	}
}

?>