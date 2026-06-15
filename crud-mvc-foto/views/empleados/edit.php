<h2>Editar Empleado</h2>
<form action="index.php?action=update" method="POST" enctype="multipart/form-data">
       <input type="hidden" name="id" value="<?= $empleado['id'] ?>">
       <label>Apellidos</label>
       <input type="text" name="apellidos" value="<?= $empleado['apellidos'] ?>">
       <br><br>
       <label>Nombres</label>
       <input type="text" name="nombres" value="<?= $empleado['nombres'] ?>">
       <br><br>
       <label>Fecha ingreso</label>
       <input type="date" name="fecha_ingreso" value="<?= $empleado['fecha_ingreso'] ?>">
       <br><br>
       <?php if ($empleado['foto']) : ?>
              <img src="uploads/<?= $empleado['foto'] ?>" width="120">
              <br><br>
       <?php endif; ?>
       <label>Cambiar foto</label>
       <input type="file" name="foto"><br><br>
       <label>
              <input type="checkbox" name="activo" <?= $empleado['activo'] ? 'checked' : '' ?>>
              Activo
       </label>
       <br><br>
       <button type="submit">Actualizar</button>
</form>