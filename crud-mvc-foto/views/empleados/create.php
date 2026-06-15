<h2>Nuevo Empleado</h2>
<!-- El atributo enctype="multipart/form-data" es necesario para subir archivos -->
<form action="index.php?action=store"  method="POST"  enctype="multipart/form-data">

    <label>Apellidos</label>
    <input type="text" name="apellidos"><br><br>

    <label>Nombres</label>
    <input type="text" name="nombres"> <br><br>
<
    <label>Fecha ingreso</label>
    <input type="date" name="fecha_ingreso"> <br><br>

    <label>Foto</label>
    <input type="file" name="foto" accept="image/*"><br><br>

    <label>
        <input type="checkbox" name="activo" checked>
        Activo
    </label>
    <br><br>

    <button type="submit"> Guardar </button>
</form>