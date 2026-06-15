<h2>Datos del Empleado</h2>

<p>Apellidos:<?= $empleado['apellidos'] ?></p>
<p>Nombres:<?= $empleado['nombres'] ?></p>
<p>Fecha ingreso:<?= $empleado['fecha_ingreso'] ?></p>
<p>Estado:<?= $empleado['activo'] ? 'Activo' : 'Inactivo'; ?></p>

<?php if ($empleado['foto']) : ?>
    <img src="uploads/<?= $empleado['foto'] ?>" width="200">
<?php endif; ?>