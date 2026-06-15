<?php

class Empleado
{
  private $conn;
  private $tabla = "emple"; 

  public function __construct($db)
  {
    $this->conn = $db;
  }

  // LISTAR TODOS LOS REGISTROS
  public function listar()
  {
    $sql = "SELECT * FROM {$this->tabla} ORDER BY id DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt;
  }

  // BUSCAR UN EMPLEADO POR SU ID
  public function buscar($id)
  {
    $sql = "SELECT * FROM {$this->tabla} WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // INSERTAR NUEVO REGISTRO
  public function guardar(
    $apellidos,
    $nombres,
    $fecha_ingreso,
    $foto,
    $activo
  ) {
    // CORREGIDO: Se añadió ":" a :fecha_ingreso en la sección VALUES
    $sql = "INSERT INTO {$this->tabla} (apellidos, nombres, fecha_ingreso, foto, activo)
            VALUES (:apellidos, :nombres, :fecha_ingreso, :foto, :activo)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':apellidos', $apellidos, PDO::PARAM_STR);
    $stmt->bindParam(':nombres', $nombres, PDO::PARAM_STR);
    $stmt->bindParam(':fecha_ingreso', $fecha_ingreso, PDO::PARAM_STR);
    $stmt->bindParam(':foto', $foto, PDO::PARAM_STR);
    $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);
    return $stmt->execute();
  }

  // ACTUALIZAR REGISTRO EXISTENTE (Desde el Modal o Formulario)
  public function actualizar(
    $id,
    $apellidos,
    $nombres,
    $fecha_ingreso,
    $foto,
    $activo
  ) {
    $sql = "UPDATE {$this->tabla} SET
                apellidos     = :apellidos,
                nombres       = :nombres,
                fecha_ingreso = :fecha_ingreso,
                foto          = :foto,
                activo        = :activo
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':apellidos', $apellidos, PDO::PARAM_STR);
    $stmt->bindParam(':nombres', $nombres, PDO::PARAM_STR);
    $stmt->bindParam(':fecha_ingreso', $fecha_ingreso, PDO::PARAM_STR);
    $stmt->bindParam(':foto', $foto, PDO::PARAM_STR);
    $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);
    return $stmt->execute();
  }

  // ELIMINAR REGISTRO
  public function eliminar($id)
  {
    $sql = "DELETE FROM {$this->tabla} WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
  }
}