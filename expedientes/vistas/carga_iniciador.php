<?php
// LÓGICA DEL CONTROLADOR CONSOLIDADA AL PRINCIPIO DE LA VISTA
session_start();
require 'header.php';
require 'head.php';

// Lógica para recuperar y limpiar datos de formulario y mensajes de sesión
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);

$mensaje = $_SESSION['mensaje'] ?? null;
$tipo = $_SESSION['tipo_mensaje'] ?? 'info';

if ($mensaje) {
    // Limpieza de sesión después de obtener los datos para el JS
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}
?>

<!DOCTYPE html>
<html lang="es">

<body>
    <div class="container-fluid">
        <div class="row">
            <?php require 'sidebar.php'; ?>
            
            <main class="col-12 col-md-10 ms-sm-auto px-4">
                

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1>Nuevo Iniciador</h1>
                    <div>
                        <a href="acciones_iniciadores.php" class="btn btn-secondary px-4 me-2">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <a href="listar_iniciadores.php" class="btn btn-primary px-4">
                            <i class="bi bi-journal-text"></i> Ver Listado
                        </a>
                    </div>
                </div>

                <form action="procesar_carga_iniciador_simple.php" method="POST" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-person-fill text-primary me-2"></i>
                                        Datos Personales
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="apellido" class="form-label">Apellido *</label>
                                        <input type="text" class="form-control" id="apellido" name="apellido" 
                                               value="<?= htmlspecialchars($form_data['apellido'] ?? '') ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">Nombre *</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" 
                                               value="<?= htmlspecialchars($form_data['nombre'] ?? '') ?>" required>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="dni" class="form-label">DNI *</label>
                                                <input type="text" class="form-control" id="dni" name="dni" 
                                                       value="<?= htmlspecialchars($form_data['dni'] ?? '') ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="cuil" class="form-label">CUIL</label>
                                                <input type="text" class="form-control" id="cuil" name="cuil" 
                                                       value="<?= htmlspecialchars($form_data['cuil'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" 
                                               value="<?= htmlspecialchars($form_data['fecha_nacimiento'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nacionalidad" class="form-label">Nacionalidad</label>
                                                <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" 
                                                       value="<?= htmlspecialchars($form_data['nacionalidad'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="estado_civil" class="form-label">Estado Civil</label>
                                                <select class="form-select" id="estado_civil" name="estado_civil">
                                                    <option value="">Seleccionar...</option>
                                                    <option value="Soltero/a" <?= ($form_data['estado_civil'] ?? '') === 'Soltero/a' ? 'selected' : '' ?>>Soltero/a</option>
                                                    <option value="Casado/a" <?= ($form_data['estado_civil'] ?? '') === 'Casado/a' ? 'selected' : '' ?>>Casado/a</option>
                                                    <option value="Divorciado/a" <?= ($form_data['estado_civil'] ?? '') === 'Divorciado/a' ? 'selected' : '' ?>>Divorciado/a</option>
                                                    <option value="Viudo/a" <?= ($form_data['estado_civil'] ?? '') === 'Viudo/a' ? 'selected' : '' ?>>Viudo/a</option>
                                                    <option value="Unión de hecho" <?= ($form_data['estado_civil'] ?? '') === 'Unión de hecho' ? 'selected' : '' ?>>Unión de hecho</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="profesion" class="form-label">Profesión</label>
                                        <input type="text" class="form-control" id="profesion" name="profesion" 
                                               value="<?= htmlspecialchars($form_data['profesion'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-telephone-fill text-success me-2"></i>
                                        Contacto
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?= htmlspecialchars($form_data['email'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="tel" class="form-label">Teléfono</label>
                                                <input type="text" class="form-control" id="tel" name="tel" 
                                                       value="<?= htmlspecialchars($form_data['tel'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="cel" class="form-label">Celular</label>
                                                <input type="text" class="form-control" id="cel" name="cel" 
                                                       value="<?= htmlspecialchars($form_data['cel'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-house-fill text-info me-2"></i>
                                        Domicilio
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label for="calle" class="form-label">Calle</label>
                                                <input type="text" class="form-control" id="calle" name="calle" 
                                                       value="<?= htmlspecialchars($form_data['calle'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="numero" class="form-label">Número</label>
                                                <input type="text" class="form-control" id="numero" name="numero" 
                                                       value="<?= htmlspecialchars($form_data['numero'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="piso" class="form-label">Piso</label>
                                                <input type="text" class="form-control" id="piso" name="piso" 
                                                       value="<?= htmlspecialchars($form_data['piso'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="depto" class="form-label">Departamento</label>
                                                <input type="text" class="form-control" id="depto" name="depto" 
                                                       value="<?= htmlspecialchars($form_data['depto'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label for="localidad" class="form-label">Localidad</label>
                                                <input type="text" class="form-control" id="localidad" name="localidad" 
                                                       value="<?= htmlspecialchars($form_data['localidad'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="cp" class="form-label">Código Postal</label>
                                                <input type="text" class="form-control" id="cp" name="cp" 
                                                       value="<?= htmlspecialchars($form_data['cp'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-chat-text-fill text-warning me-2"></i>
                                Observaciones
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="observaciones" class="form-label">Observaciones adicionales</label>
                                <textarea class="form-control" id="observaciones" name="observaciones" rows="4"><?= htmlspecialchars($form_data['observaciones'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <div>
                            <button type="reset" class="btn btn-outline-secondary px-4 me-2">
                                <i class="bi bi-eraser"></i> Limpiar Campos
                            </button>
                            <a href="acciones_iniciadores.php" class="btn btn-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Volver
                            </a>
                        </div>
                        
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> Guardar Iniciador
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Validación de formulario de Bootstrap
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                });
            });
        })();

        // Mostrar SweetAlert si hay un mensaje (usando las variables $mensaje y $tipo preparadas al inicio)
        <?php if ($mensaje): ?>
            
            <?php if ($tipo === 'success'): ?>
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: '<?= addslashes($mensaje) ?>',
                showCancelButton: true,
                confirmButtonText: 'Ir al Listado',
                cancelButtonText: 'Crear Otro',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'listar_iniciadores.php';
                } else {
                    // Limpiar el formulario para crear otro
                    document.querySelector('form').reset();
                    document.querySelector('form').classList.remove('was-validated'); 
                }
            });
            <?php elseif ($tipo === 'danger' || $tipo === 'error'): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?= addslashes($mensaje) ?>',
                confirmButtonColor: '#dc3545'
            });
            <?php else: ?>
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: '<?= addslashes($mensaje) ?>',
                confirmButtonColor: '#0d6efd'
            });
            <?php endif; ?>
        <?php endif; ?>
    </script>
</body>
</html>