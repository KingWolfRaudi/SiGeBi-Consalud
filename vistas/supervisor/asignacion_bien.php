<?php include '../database/conexion.php'; ?>
<?php require_once 'functions.php';?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Asignacion</title>
	<link rel="stylesheet" href="../css/normalize.css">
	<link rel="stylesheet" href="../css/sweetalert2.css">
	<link rel="stylesheet" href="../css/material.min.css">
	<link rel="stylesheet" href="../css/material-design-iconic-font.min.css">
	<link rel="stylesheet" href="../css/jquery.mCustomScrollbar.css">
	<link rel="stylesheet" href="../css/main.css">
	<script>window.jQuery || document.write('<script src="../js/jquery-1.11.2.min.js"><\/script>')</script>
	<script src="../js/material.min.js" ></script>
	<script src="../js/sweetalert2.min.js" ></script>
	<script src="../js/jquery.mCustomScrollbar.concat.min.js" ></script>
	<script src="../js/main.js" ></script>
	<style>
		#bien-modal {
		  position: fixed;
		  top: 50%;
		  left: 50%;
		  transform: translate(-50%, -50%);
		  margin: 0;
		  width: 80%;
		  max-width: 800px;
		}
	</style>
    <?php
    $bienesOptions = [];
$sql = "SELECT b.bien_serie, b.bien_serial, b.bien_nombre, t.tipo_nombre, m.marca_nombre, mo.modelo_nombre, b.bien_descripcion FROM bien b LEFT JOIN tipo t ON b.tipo_id = t.tipo_id LEFT JOIN marca m ON b.marca_id = m.marca_id LEFT JOIN modelo mo ON b.modelo_id = mo.modelo_id WHERE b.estado_id IN (1, 2) ORDER BY b.bien_serie ASC";
    $result = $conexion->query($sql);
    while ($row = $result->fetch_assoc()) {
        $details = htmlspecialchars($row["bien_serie"]) . ' - ' . htmlspecialchars($row["bien_serial"]) . ' - ' . htmlspecialchars($row["tipo_nombre"]) . ' - ' . htmlspecialchars($row["bien_nombre"]) . ' - ' . htmlspecialchars($row["marca_nombre"]) . ' - ' . htmlspecialchars($row["modelo_nombre"]) . ' - ' . htmlspecialchars(substr($row["bien_descripcion"], 0, 50)) ;
        $bienesOptions[] = ['value' => htmlspecialchars($row["bien_serie"]), 'text' => $details];
    }
    ?>
    <script>
    var bienesOptions = <?php echo json_encode($bienesOptions); ?>;
    var currentInput = null;
    var currentDetailsSpan = null;
    var currentLabel = null;
    var currentIndex = 0;
	</script>
	<script>
    window.addEventListener('load', function() {
        document.getElementById('cantidad_bienes').addEventListener('input', function() {
            var cantidad = parseInt(this.value) || 0;
            var container = document.getElementById('bienes-container');
            container.innerHTML = '';
            if (cantidad > 0 && cantidad <= 30) {
                for (var i = 1; i <= cantidad; i++) {
                    var div = document.createElement('div');
                    div.className = 'mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet';
                    var inputHTML = '<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label"><input class="mdl-textfield__input bien-input" type="text" name="bien_series[]" required readonly><label class="mdl-textfield__label">Bien ' + i + '</label><span id="details-' + i + '" class="details-span" style="display:block; margin-top:5px; font-size:16px;"></span></div><button class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored buscar-btn" type="button" data-index="' + i + '">Buscar Bien</button><button class="mdl-button mdl-js-button mdl-button--raised mdl-button--accent limpiar-btn" type="button" data-index="' + i + '">Limpiar</button>';
                    div.innerHTML = inputHTML;
                    container.appendChild(div);
                    componentHandler.upgradeElement(div);
                }
                document.querySelectorAll('.buscar-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        currentIndex = parseInt(this.getAttribute('data-index'));
                        var input = this.previousElementSibling.querySelector('.bien-input');
                        var detailsSpan = this.previousElementSibling.querySelector('.details-span');
                        var label = this.previousElementSibling.querySelector('.mdl-textfield__label');
                        currentInput = input;
                        currentDetailsSpan = detailsSpan;
                        currentLabel = label;
                        var partialSerie = prompt('Introduce un número de bien parcial:');
                        if (partialSerie === null || partialSerie.trim() === '') {
                            return;
                        }
                        var filteredOptions = bienesOptions.filter(function(option) {
                            return option.value.startsWith(partialSerie.trim());
                        });
                        if (filteredOptions.length === 0) {
                            alert('No se encontraron bienes con ese número.');
                            return;
                        }
                        var modalContent = '<ul class="mdl-list ">';
                        filteredOptions.forEach(function(option) {
                            modalContent += '<li class="mdl-list__item"><span class="mdl-list__item-primary-content"><span>' + option.text + '</span></span><span class="mdl-list__item-secondary-action"><button class="mdl-button mdl-js-button mdl-button--icon seleccionar-btn" data-value="' + option.value + '" data-text="' + option.text + '"><i class="zmdi zmdi-check"></i></button></span></li>';
                        });
                        modalContent += '</ul>';

                        document.getElementById('modal-content').innerHTML = modalContent;
                        var dialog = document.getElementById('bien-modal');
                        dialog.showModal();
                        componentHandler.upgradeDom();
                        document.querySelectorAll('.seleccionar-btn').forEach(function(selBtn) {
                            selBtn.addEventListener('click', function() {
                                var selectedValue = this.getAttribute('data-value');
                                var selectedText = this.getAttribute('data-text');
                                currentInput.value = selectedValue;
                                currentDetailsSpan.textContent = selectedText;
                                dialog.close();
                            });
                        });
                    });
                });
                document.querySelectorAll('.limpiar-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var input = this.previousElementSibling.previousElementSibling.querySelector('.bien-input');
                        var detailsSpan = this.previousElementSibling.previousElementSibling.querySelector('.details-span');
                        var label = this.previousElementSibling.previousElementSibling.querySelector('.mdl-textfield__label');
                        input.value = '';
                        detailsSpan.textContent = '';
                        label.textContent = 'Bien ' + this.getAttribute('data-index');
                    });
                });
            }
        });
    });
    </script>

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
				<i class="zmdi zmdi-washing-machine"></i>
			</div>

			<div class="full-width header-well-text">
				<p class="text-condensedLight">
					Asignaciones y Re Asignaciones de Bienes Nacionales
				</p>
			</div>
		</section>
		<div class="mdl-grid">
			<div class="mdl-cell mdl-cell--12-col">
			<div class="full-width panel mdl-shadow--2dp">
					<div class="full-width panel-tittle bg-primary text-center tittles">
						Asignación de Bienes Nacionales
					</div>
	
					<div class="full-width panel-content">
                    
                <form action="../php/controllers/registro_asignacion.php" method="POST" id="formAsignacionBien">
                        <div class="mdl-grid">
                            
                            <div class="mdl-cell mdl-cell--12-col">
                                <legend class="text-condensedLight"><i class="zmdi zmdi-assignment-account"></i> &nbsp; Datos del Bien y el Usuario</legend>
                                <br>
                            </div>
                            
					<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet">
						<div class="mdl-textfield mdl-js-textfield">
							<input class="mdl-textfield__input" list="usuario-list" name="usuario_ci" id="usuario_ci" required>
							<datalist id="usuario-list">
								<?php include '../database/models/usuario_options.php'; ?>
							</datalist>
							<label class="mdl-textfield__label" for="usuario_ci">Usuario Asignado</label>
						</div>
					</div>

                        <div class="mdl-cell--3-col"></div>

					<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet">
						<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
							<input class="mdl-textfield__input" type="number" id="cantidad_bienes" name="cantidad_bienes" min="1" max="30" required>
							<label class="mdl-textfield__label" for="cantidad_bienes">¿Cuántos bienes deseas asignar?</label>
						</div>
					</div>
							<div class="mdl-cell mdl-cell--12-col" id="bienes-container">
								<!-- Aquí se agregarán los selects dinámicamente -->
							</div>
							<div class="mdl-cell mdl-cell--12-col mdl-cell--12-col-tablet"></div>

                            <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet">
                                <div class="mdl-selectfield mdl-js-selectfield mdl-selectfield--floating-label">
                                    <select class="mdl-selectfield__select" id="ubicacion_id" name="ubicacion_id" required>
                                        <option value="" disabled selected>Selecciona un Departamento</option>
                                        <?php include '../database/models/departamentos.php'; ?>
                                    </select>
                                    <label class="mdl-selectfield__label" for="ubicacion_id">Ubicación (Departamento)</label>
                                </div>
                            </div>


                            
                            <div class="mdl-cell mdl-cell--12-col text-center">
                                <p class="text-center">
                                    <input type="hidden" name="action" value="asignar_bien">
                                    <button class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored mdl-js-ripple-effect" type="submit">
                                        <i class="zmdi zmdi-floppy"></i> &nbsp; Asignar Bienes
                                    </button>
                                </p>
								<!--mensajes SweetAlert2-->
							<php> <?php mostrarAlerta(); ?> </php>


                            </div>
                        </div>
                    </form>
                </div>
			</div>
			</div>
		</div>
	</section>
	<dialog id="bien-modal" class="mdl-cell mdl-cell--10-col mdl-dialog">
					<div class="full-width panel mdl-shadow--2dp">
					<div class="full-width panel-tittle bg-primary text-center tittles">
						Asignación de Bienes Nacionales
					</div>

		<div class="mdl-dialog__content" id="modal-content">
			<!-- Content will be populated by JavaScript -->
		</div>
		<div class="mdl-dialog__actions">
			<button type="button" class="mdl-button close-modal">Cerrar</button>
		</div>
	</dialog>
	<script>
		document.querySelector('.close-modal').addEventListener('click', function() {
			document.getElementById('bien-modal').close();
		});
	</script>
</body>
</html>

