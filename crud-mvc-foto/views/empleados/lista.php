<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Talent Management - Máximo Nivel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            --brand-primary: #0f172a;
            --brand-secondary: #1e293b;
            --accent-color: #3b82f6;
            --accent-success: #10b981;
            --accent-danger: #ef4444;
            --card-shadow: 0 12px 30px -5px rgba(15, 23, 42, 0.04), 0 4px 12px -5px rgba(15, 23, 42, 0.03);
        }

        body { 
            background: var(--bg-main); 
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #334155;
        }

        /* Navbar de Alta Gama con Efecto de Cristal */
        .navbar-premium { 
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-secondary) 100%); 
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
            border-bottom: 2px solid rgba(59, 130, 246, 0.2);
        }

        /* Animación de Pulso para el Servidor */
        @keyframes pulse-glow {
            0% { transform: scale(0.95); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.5; }
        }
        .animate-pulse-glow {
            animation: pulse-glow 2s infinite ease-in-out;
            display: inline-block;
        }

        /* Tarjetas de Empleados con Efecto Sticker y Hover Suave */
        .card-employee {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-top: 4px solid var(--accent-color); /* Sticker superior */
            border-radius: 22px;
            background: #ffffff;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-employee:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px -5px rgba(15, 23, 42, 0.08);
            border-top-color: #2563eb;
        }

        /* Bordes dinámicos de sticker según estado */
        .border-sticker-active { border-top: 4px solid var(--accent-success) !important; }
        .border-sticker-inactive { border-top: 4px solid var(--accent-danger) !important; }

        /* Contenedor de Foto de Perfil con Doble Anillo */
        .avatar-container {
            position: relative;
            width: 92px;
            height: 92px;
            margin: 0 auto;
            padding: 3px;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            border-radius: 50%;
        }
        .img-avatar-premium { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 3px solid #ffffff;
        }
        .avatar-null-premium { 
            width: 100%; 
            height: 100%; 
            border-radius: 50%; 
            background: #f8fafc; 
            color: #94a3b8; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 2.2rem; 
            border: 3px dashed #cbd5e1; 
        }

        /* Indicador de Estado Flotante Tipo Sticker */
        .status-badge-dot {
            position: absolute;
            bottom: 4px;
            right: 4px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 3px solid #ffffff;
            box-shadow: 0 3px 6px rgba(0,0,0,0.16);
            z-index: 10;
        }

        /* Tarjetas de Estadísticas Avanzadas */
        .card-counter {
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            background: #ffffff;
            box-shadow: var(--card-shadow);
            padding: 22px;
            transition: transform 0.2s;
        }
        .card-counter:hover {
            transform: scale(1.02);
        }

        /* Botones Estilizados Premium */
        .btn-action-pill {
            border-radius: 50px;
            padding: 9px 18px;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .btn-quick-view {
            background: #f1f5f9;
            color: #64748b;
            border: none;
        }
        .btn-quick-view:hover {
            background: #e2e8f0;
            color: #334155;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium py-3 mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <div class="bg-primary bg-gradient p-2 rounded-3 d-flex align-items-center justify-content-center shadow-sm">
                    <i class="bi bi-shield-lock-fill text-white fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold d-block lh-1 text-white" style="letter-spacing: 0.5px;">TalentOS</span>
                    <small class="text-white-50 font-monospace" style="font-size: 0.75rem;">v2.2 Enterprise</small>
                </div>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3 text-white">
                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill font-monospace small d-flex align-items-center gap-2">
                    <i class="bi bi-circle-fill text-success animate-pulse-glow" style="font-size: 0.6rem;"></i> Servidor Activo
                </span>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        
        <div class="row align-items-center mb-5">
            <div class="col-md-8">
                <h2 class="fw-black text-dark tracking-tight mb-1" style="font-weight: 800;">Panel de Control de Colaboradores</h2>
                <p class="text-muted mb-0">Ecosistema administrativo distribuido basado en arquitectura Modelo-Vista-Controlador.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="index.php?action=create" class="btn btn-primary btn-action-pill d-inline-flex align-items-center gap-2 shadow-sm" style="background-color: var(--accent-color); border: none;">
                    <i class="bi bi-person-plus-fill"></i> Registrar Colaborador
                </a>
            </div>
        </div>

        <?php 
            // Inicializar contadores para las métricas superiores (Mantenemos tu lógica intacta)
            $total = 0; $activos = 0; $inactivos = 0;
            $tarjetas_buffer = [];
            while ($row = $empleados->fetch(PDO::FETCH_ASSOC)) {
                $total++;
                if ($row['activo'] == 1) $activos++; else $inactivos++;
                $tarjetas_buffer[] = $row;
            }
        ?>
        
        <div class="row g-4 mb-5">
            <div class="col-6 col-md-4">
                <div class="card-counter d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 shadow-sm"><i class="bi bi-people-fill fs-3"></i></div>
                    <div><h4 class="fw-bold text-dark mb-0"><?= $total ?></h4><small class="text-muted text-uppercase font-monospace fw-bold" style="font-size:0.65rem; letter-spacing: 0.5px;">Total Personal</small></div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card-counter d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-4 shadow-sm"><i class="bi bi-person-check-fill fs-3"></i></div>
                    <div><h4 class="fw-bold text-dark mb-0"><?= $activos ?></h4><small class="text-success text-uppercase font-monospace fw-bold" style="font-size:0.65rem; letter-spacing: 0.5px;">Personal Activo</small></div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card-counter d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-4 shadow-sm"><i class="bi bi-person-x-fill fs-3"></i></div>
                    <div><h4 class="fw-bold text-dark mb-0"><?= $inactivos ?></h4><small class="text-danger text-uppercase font-monospace fw-bold" style="font-size:0.65rem; letter-spacing: 0.5px;">Personal Inactivo</small></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($tarjetas_buffer as $row): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-employee <?= ($row['activo'] == 1) ? 'border-sticker-active' : 'border-sticker-inactive' ?>">
                        <div class="card-body p-4 text-center">
                            
                            <div class="avatar-container mb-3">
                                <?php if (!empty($row['foto']) && file_exists('uploads/' . $row['foto'])): ?>
                                    <img src="uploads/<?= $row['foto'] ?>" class="img-avatar-premium" alt="Fotografía">
                                <?php else: ?>
                                    <div class="avatar-null-premium"><i class="bi bi-person"></i></div>
                                <?php endif; ?>
                                
                                <div class="status-badge-dot <?= ($row['activo'] == 1) ? 'bg-success' : 'bg-danger' ?>"></div>
                            </div>

                            <h5 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($row['apellidos']) ?></h5>
                            <p class="text-secondary small mb-3 text-truncate fw-medium"><?= htmlspecialchars($row['nombres']) ?></p>
                            
                            <hr class="text-black-50 my-3 opacity-10">

                            <div class="d-flex justify-content-between align-items-center bg-light rounded-4 p-2.5 mb-4 text-start border border-light-subtle">
                                <div class="ps-2">
                                    <small class="text-muted d-block text-uppercase font-monospace fw-bold" style="font-size: 0.6rem;">F. Ingreso</small>
                                    <span class="small fw-semibold text-dark"><i class="bi bi-calendar3 me-1 text-primary"></i><?= date('d/m/Y', strtotime($row['fecha_ingreso'])) ?></span>
                                </div>
                                <div class="text-end pe-2">
                                    <small class="text-muted d-block text-uppercase font-monospace fw-bold" style="font-size: 0.6rem;">Identificador</small>
                                    <span class="badge bg-slate-200 text-dark border rounded-pill font-monospace fw-bold" style="background-color: #e2e8f0;">#<?= $row['id'] ?></span>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-flex justify-content-center">
                                <a href="index.php?action=show&id=<?= $row['id'] ?>" class="btn btn-quick-view p-2 rounded-3" title="Detalles Ficha"><i class="bi bi-eye-fill"></i></a>
                                
                                <button type="button" class="btn btn-primary bg-opacity-10 text-primary btn-sm btn-action-pill flex-grow-1 d-flex align-items-center justify-content-center gap-1 bg-primary border-0 shadow-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditarLinea"
                                        data-id="<?= $row['id'] ?>"
                                        data-apellidos="<?= htmlspecialchars($row['apellidos']) ?>"
                                        data-nombres="<?= htmlspecialchars($row['nombres']) ?>"
                                        data-fecha="<?= $row['fecha_ingreso'] ?>"
                                        data-activo="<?= $row['activo'] ?>">
                                    <i class="bi bi-pencil-square"></i> Modificar
                                </button>
                                
                                <a href="index.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-danger bg-opacity-10 text-danger btn-sm p-2 rounded-3 border-0 bg-danger" onclick="return confirm('¿Eliminar este colaborador de manera permanente?');"><i class="bi bi-trash3-fill"></i></a>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="modal fade" id="modalEditarLinea" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
                <div class="modal-header text-white border-0 py-3" style="background: var(--brand-primary); border-top-left-radius: 24px; border-top-right-radius: 24px;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-sliders2 me-2 text-info"></i> Gestión Interna de Perfil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="index.php?action=update" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id" id="modal-id">

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Apellidos Completos</label>
                            <input type="text" class="form-control px-3 py-2" name="apellidos" id="modal-apellidos" required style="border-radius: 12px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Nombres Completos</label>
                            <input type="text" class="form-control px-3 py-2" name="nombres" id="modal-nombres" required style="border-radius: 12px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Fecha de Alta o Ingreso</label>
                            <input type="date" class="form-control px-3 py-2" name="fecha_ingreso" id="modal-fecha" required style="border-radius: 12px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Actualizar Credencial Fotográfica</label>
                            <input type="file" class="form-control px-3 py-2" name="foto" accept="image/*" style="border-radius: 12px;">
                            <div class="form-text text-muted small">Opcional. Al omitirse conserva el archivo actual del host.</div>
                        </div>

                        <div class="form-check form-switch mt-4 bg-light p-3 rounded-3 border border-light d-flex align-items-center justify-content-between">
                            <label class="form-check-label fw-semibold text-dark mb-0" for="modal-activo"><i class="bi bi-person-bounding-box text-primary me-2"></i>Habilitar acceso del colaborador</label>
                            <input class="form-check-input ms-0" type="checkbox" role="switch" name="activo" id="modal-activo" value="1" style="width: 2.5em; height: 1.25em;">
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 py-3" style="border-bottom-left-radius: 24px; border-bottom-right-radius: 24px;">
                        <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal" style="border-radius: 12px;">Descartar</button>
                        <button type="submit" class="btn btn-dark px-4 py-2 shadow-sm" style="border-radius: 12px; background: var(--brand-primary); border: none;">
                            Actualizar Datos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const modalEditar = document.getElementById('modalEditarLinea');
        if (modalEditar) {
            modalEditar.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                
                const id = button.getAttribute('data-id');
                const apellidos = button.getAttribute('data-apellidos');
                const nombres = button.getAttribute('data-nombres');
                const fecha = button.getAttribute('data-fecha');
                const activo = button.getAttribute('data-activo');

                document.getElementById('modal-id').value = id;
                document.getElementById('modal-apellidos').value = apellidos;
                document.getElementById('modal-nombres').value = nombres;
                document.getElementById('modal-fecha').value = fecha;
                
                const checkboxActivo = document.getElementById('modal-activo');
                checkboxActivo.checked = (activo == "1");
            });
        }
    </script>
</body>
</html>