<?php
include '../database/conexion.php';

// Get user details for nav
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
$usuario_apellido = $_SESSION['usuario_apellido'] ?? '';
$usuario_user = $_SESSION['usuario_user'] ?? '';
$rol_nombre = $_SESSION['rol_nombre'] ?? '';


$query_floors = "SELECT DISTINCT ubicacion_piso FROM ubicacion ORDER BY ubicacion_piso";
$result_floors = $conexion->query($query_floors);

$query_areas = "SELECT ubicacion_nombre, ubicacion_id, ubicacion_piso FROM ubicacion ORDER BY ubicacion_piso";
$result_areas = $conexion->query($query_areas);

$floors = [];
while ($row = $result_floors->fetch_assoc()) {
    $floors[] = $row['ubicacion_piso'];
}
$areas = [];
while ($row = $result_areas->fetch_assoc()) {
    $areas[] = ['id' => $row['ubicacion_id'], 'nombre' => $row['ubicacion_nombre'], 'piso' => $row['ubicacion_piso']];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Reporte Inventario</title>
	<link rel="stylesheet" href="../css/normalize.css">
	<link rel="stylesheet" href="../css/sweetalert2.css">
	<link rel="stylesheet" href="../css/material.min.css">
	<link rel="stylesheet" href="../css/material-design-iconic-font.min.css">
	<link rel="stylesheet" href="../css/jquery.mCustomScrollbar.css">
	<link rel="stylesheet" href="../css/main.css">
  
  <style>
    #modal-reportes {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      margin: 0;
      width: 80%;
      max-width: 800px;
      z-index: 1050; /* Ensure it's above other elements */
    }
  </style>

	<script>window.jQuery || document.write('<script src="../js/jquery-1.11.2.min.js"><\/script>')</script>
	<script src="../js/material.min.js" ></script>
	<script src="../js/sweetalert2.min.js" ></script>
	<script src="../js/jquery.mCustomScrollbar.concat.min.js" ></script>
	<script src="../js/main.js" ></script>
</head>
<body>
	<!-- navLateral -->
	<section class="full-width navLateral">
		<div class="full-width navLateral-bg btn-menu"></div>
		<div class="full-width navLateral-body">
			<div class="full-width navLateral-body-logo text-center tittles">
				<i class="zmdi zmdi-close btn-menu"></i> SIGEBINAC 
			</div>
			<figure class="full-width navLateral-body-tittle-menu">
				<div>
					<img src="../assets/img/avatar-male.png" alt="Avatar" class="img-responsive">
				</div>
				<figcaption>
					<span>
						<?php echo htmlspecialchars($usuario_nombre) . ' ' . htmlspecialchars($usuario_apellido); ?><br>
						<small><?php echo htmlspecialchars($rol_nombre); ?></small>
					</span>
				</figcaption>
			</figure>
			<nav class="full-width">
				<ul class="full-width list-unstyle menu-principal">
					<li class="full-width">
						<a href="../php/dashboard.php?view=comunes/home" class="full-width">
							<div class="navLateral-body-cl">
								<i class="zmdi zmdi-view-dashboard"></i>
							</div>
							<div class="navLateral-body-cr">
								INICIO
							</div>
						</a>
					</li>
					<li class="full-width divider-menu-h"></li>
					<li class="full-width">
						<a href="#!" class="full-width btn-subMenu">
							<div class="navLateral-body-cl">
								<i class="zmdi zmdi-case"></i>
							</div>
							<div class="navLateral-body-cr">								
								SUPERVISORES							
							</div>
							<span class="zmdi zmdi-chevron-left"></span>
						</a>
						<ul class="full-width menu-principal sub-menu-options">
							<li class="full-width">
							<a href="../php/dashboard.php?view=supervisor/bienes" class="full-width">
								<div class="navLateral-body-cl">
									<i class="zmdi zmdi-washing-machine"></i>
								</div>
								<div class="navLateral-body-cr">
									INGRESO DE BIENES
								</div>
							</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/inventario" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-store"></i>
									</div>
								<div class="navLateral-body-cr">
									INVENTARIO DE BIENES
								</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/categorias" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-label"></i>
									</div>
									<div class="navLateral-body-cr">
										CATEGORIA DE BIEN
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/tipos" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-tag"></i>
									</div>
									<div class="navLateral-body-cr">
										TIPOS DE BIEN
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/marcas_modelos" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-store"></i>
									</div>
									<div class="navLateral-body-cr">
										MARCAS Y MODELOS
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/asignacion_bien" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-widgets"></i>
									</div>
									<div class="navLateral-body-cr">
										ASIGNACIONES
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/reporte_inventario" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-tag"></i>
									</div>
									<div class="navLateral-body-cr">
										REPORTES DE INVENTARIO
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=supervisor/usuarios_comunes" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-account"></i>
									</div>
									<div class="navLateral-body-cr">
										USUARIOS COMUNES
									</div>
								</a>
							</li>
						</ul>
					</li>
					<li class="full-width divider-menu-h"></li>
					<li class="full-width">
						<a href="#!" class="full-width btn-subMenu">
							<div class="navLateral-body-cl">
								<i class="zmdi zmdi-settings"></i>
							</div>
							<div class="navLateral-body-cr">
								TÉCNICOS
							</div>
							<span class="zmdi zmdi-chevron-left"></span>
						</a>
						<ul class="full-width menu-principal sub-menu-options">
							<li class="full-width">
								<a href="../php/dashboard.php?view=tecnicos/movimientos" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-truck"></i>
									</div>
									<div class="navLateral-body-cr">
										MOVIMIENTOS
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=tecnicos/lista_movimientos" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-store"></i>
									</div>
									<div class="navLateral-body-cr">
										LISTADO MOVIMIENTOS
									</div>
								</a>
							</li>
						</ul>
					</li>
					<li class="full-width divider-menu-h"></li>
					<li class="full-width">
						<a href="#!" class="full-width btn-subMenu">
							<div class="navLateral-body-cl">
								<i class="zmdi zmdi-face"></i>
							</div>
							<div class="navLateral-body-cr">
								ADMINISTRADORES
							</div>
							<span class="zmdi zmdi-chevron-left"></span>
						</a>
						<ul class="full-width menu-principal sub-menu-options">
							<li class="full-width">
								<a href="../php/dashboard.php?view=admin/usuarios" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-account"></i>
									</div>
									<div class="navLateral-body-cr">
										USUARIOS
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=admin/ubicaciones" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-pin"></i>
									</div>
									<div class="navLateral-body-cr">
										UBICACIONES
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=admin/lista_asignaciones" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-store"></i>
									</div>
									<div class="navLateral-body-cr">
										LISTADO ASIGNACIONES
									</div>
								</a>
							</li>
							<li class="full-width">
								<a href="../php/dashboard.php?view=admin/desincorporacion" class="full-width">
									<div class="navLateral-body-cl">
										<i class="zmdi zmdi-widgets"></i>
									</div>
									<div class="navLateral-body-cr">
										DESINCORPORACIONES
									</div>
								</a>
							</li>

								<li class="full-width">
									<a href="../php/dashboard.php?view=admin/lista_desincorporaciones" class="full-width">
										<div class="navLateral-body-cl">
											<i class="zmdi zmdi-store"></i>
										</div>
										<div class="navLateral-body-cr">
											LISTADO DESINCORPORACIONES
										</div>
									</a>
								</li>

							</ul>
					</li>
				</ul>
			</nav>
		</div>
	</section>
	<!-- pageContent -->
	<section class="full-width pageContent">
		<!-- navBar -->
		<div class="full-width navBar">
			<div class="full-width navBar-options">
				<i class="zmdi zmdi-swap btn-menu" id="btn-menu"></i>	
				<div class="mdl-tooltip" for="btn-menu">Ocultar / Mostrar Menu</div>
				<nav class="navBar-options-list">
					<ul class="list-unstyle">
						<li class="btn-exit" id="btn-exit">
							<i class="zmdi zmdi-power"></i>
							<div class="mdl-tooltip" for="btn-exit">Cerrar Sesion</div>
						</li>
						<li class="text-condensedLight noLink" ><small><?php echo htmlspecialchars($usuario_user); ?></small></li>
						<li class="noLink">
							<figure>
								<img src="../assets/img/avatar-male.png" alt="Avatar" class="img-responsive">
							</figure>
						</li>
					</ul>
				</nav>
			</div>
		</div>

		<section class="full-width header-well">
			<div class="full-width header-well-icon">
				<i class="zmdi zmdi-label"></i>
			</div>
			<div class="full-width header-well-text">
				<p class="text-condensedLight">
					Generar reporte de inventario. Seleccione piso y departamento para exportar.
				</p>
			</div>
		</section>

		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
				<div class="full-width panel mdl-shadow--2dp">
					<div class="full-width panel-tittle bg-primary text-center tittles">
						Generar Reporte de Inventario
					</div>
					<div class="full-width panel-content">
						<form method="POST" action="reportes/exportar_inventario.php">
							<div class="mdl-grid">
							<div class="mdl-cell--1-col"></div>
							<label for="piso"><h5>Piso:</h5></label>
							<select name="piso" id="piso" required class="mdl-cell mdl-cell--4-col">
								<option value="">-- Seleccione Piso --</option>
								<?php foreach ($floors as $floor): ?>
									<option value="<?php echo htmlspecialchars($floor); ?>"><?php echo htmlspecialchars($floor); ?></option>
								<?php endforeach; ?>
							</select>

							<div class="mdl-cell--1-col"></div>

							<!-- Departamento select removed as per user request -->
							<label for="ubicacion_id"><h5>Área:</h5></label>
							<select name="ubicacion_id" id="ubicacion_id" required class="mdl-cell mdl-cell--4-col">
								<option value="">-- Seleccione Área --</option>
								<?php foreach ($areas as $area): ?>
									<option data-piso="<?php echo htmlspecialchars($area['piso']); ?>" value="<?php echo htmlspecialchars($area['id']); ?>"><?php echo htmlspecialchars($area['nombre']); ?></option>
								<?php endforeach; ?>
							</select>
							<div class="mdl-cell--12-col"></div>

							<br>
							<br>
						</div>
							<p class="text-center">
								<button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored mdl-js-ripple-effect">
									Exportar Inventario
								</button>
								
								<button id="btn-show-reportes" class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored mdl-js-ripple-effect">
										Mostrar Reportes Guardados
								</button>
							</p>
						</form>
					</div>
				</div>
			</div>
		</div>

</section>

<!-- Botón para abrir ventana modal -->


<!-- Ventana modal para mostrar archivos -->
<dialog id="modal-reportes" class="mdl-cell mdl-cell--10-col mdl-dialog" style="width: 80%; max-width: 800px;">
    <div class="full-width panel mdl-shadow--2dp">
        <div class="full-width panel-tittle bg-primary text-center tittles">
            Reportes de Inventario Guardados
        </div>
        <div class="mdl-dialog__content" id="modal-content-reportes" style="max-height: 400px; overflow-y: auto;">
            <!-- Contenido con lista de archivos JSON dinámico -->
            <p>Cargando archivos...</p>
        </div>
        <div class="mdl-dialog__actions">
            <button type="button" class="mdl-button close-modal-reportes">Cerrar</button>
        </div>
    </div>
</dialog>

<script>
    $(document).ready(function() {
        var modal = document.getElementById('modal-reportes');
        var modalContent = $('#modal-content-reportes');

        // Abrir modal y cargar JSON con archivos
        $('#btn-show-reportes').click(function() {
            modal.showModal();
            modalContent.html('<p>Cargando archivos...</p>');

            fetch('../php/controllers/listar_reportes_inventario.php')
                .then(response => response.json())
                .then(data => {
                    if(data.error) {
                        modalContent.html('<p>Error al obtener archivos: ' + data.error + '</p>');
                        return;
                    }
                    if(data.length === 0) {
                        modalContent.html('<p>No hay archivos en el directorio.</p>');
                        return;
                    }
                    var listHtml = '<ul class="mdl-list">';
                    data.forEach(function(file) {
                        var downloadLink = file.ruta_relativa;
                        var fileName = file.nombre;
                        var fileDate = file.fecha_modificacion;
                        var fileSizeKB = (file.tamano/1024).toFixed(2);
                        listHtml += '<li class="mdl-list__item">';
                        listHtml += '<span class="mdl-list__item-primary-content">' + fileName + ' (' + fileSizeKB + ' KB) - ' + fileDate + '</span>';
                        listHtml += '<span class="mdl-list__item-secondary-action"><a href="SiGeBiNac/' + downloadLink + '" target="_blank" class="mdl-button mdl-js-button mdl-button--icon" title="Descargar"><i class="zmdi zmdi-download"></i></a></span>';
                        listHtml += '</li>';
                    });
                    listHtml += '</ul>';
                    modalContent.html(listHtml);
                    componentHandler.upgradeDom();
                })
                .catch(error => {
                    modalContent.html('<p>Error al cargar archivos. Revisa la consola.</p>');
                    console.error('Fetch error:', error);
                });
        });

        // Cerrar modal
        $('.close-modal-reportes').click(function() {
            modal.close();
        });
    });
</script>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const pisoSelect = document.getElementById('piso');
			const areaSelect = document.getElementById('ubicacion_id');
			const allOptions = Array.from(areaSelect.options);

			pisoSelect.addEventListener('change', function() {
				const selectedPiso = this.value;

				// Reset area options
				areaSelect.innerHTML = '<option value="">-- Seleccione Área --</option>';

				// Filter and add options that match selected piso
				allOptions.forEach(option => {
					// option has dataset attribute with piso
					if (option.dataset.piso === selectedPiso || selectedPiso === '') {
						areaSelect.appendChild(option);
					}
				});
				// Clear the encargado label when piso changes
				document.getElementById('label-encargado').style.display = 'none';
				document.getElementById('label-encargado').innerText = '';
			});

			areaSelect.addEventListener('change', function() {
				const selectedAreaId = this.value;
				const labelEncargado = document.getElementById('label-encargado');
				if (selectedAreaId) {
					fetch(`../php/controllers/encargado_por_area.php?ubicacion_id=${selectedAreaId}`)
						.then(response => response.json())
						.then(data => {
							if (data.error) {
								labelEncargado.style.display = 'none';
								labelEncargado.innerText = '';
							} else {
								labelEncargado.style.display = 'block';
								labelEncargado.innerText = `Encargado: ${data.nombre} ${data.apellido} - Cargo: ${data.cargo}`;
							}
						})
						.catch(error => {
							console.error('Error al obtener datos del encargado:', error);
							labelEncargado.style.display = 'none';
							labelEncargado.innerText = '';
						});
				} else {
					labelEncargado.style.display = 'none';
					labelEncargado.innerText = '';
				}
			});
		});
	</script>
	<script src="../js/main.js"></script>
	<script>
		$(document).ready(function () {
			$('.btn-menu').on('click', function () {
				console.log('Click detectado en btn-menu');
				var navLateral = $('.navLateral');
				var pageContent = $('.pageContent');
				var navOption = $('.navBar-options');
				if(navLateral.hasClass('navLateral-change') && pageContent.hasClass('pageContent-change')) {
					navLateral.removeClass('navLateral-change');
					pageContent.removeClass('pageContent-change');
					navOption.removeClass('navBar-options-change');
					console.log('Clases removidas');
				} else {
					navLateral.addClass('navLateral-change');
					pageContent.addClass('pageContent-change');
					navOption.addClass('navBar-options-change');
					console.log('Clases agregadas');
				}
			});
			    $('.btn-subMenu').on('click', function(){
    	var subMenu=$(this).next('ul');
    	var icon=$(this).children("span");
    	if(subMenu.hasClass('sub-menu-options-show')){
    		subMenu.removeClass('sub-menu-options-show');
    		icon.addClass('zmdi-chevron-left').removeClass('zmdi-chevron-down');
    	}else{
    		subMenu.addClass('sub-menu-options-show');
    		icon.removeClass('zmdi-chevron-left').addClass('zmdi-chevron-down');
    	}
    });
		});
	</script>
</body>
</html>
