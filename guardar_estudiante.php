<?php
// ------------------------------------------------------
// guardar_estudiante.php
// Recibe los datos del formulario y los inserta en MySQL.
// ------------------------------------------------------

require_once "conexion.php";

$nombre = trim($_POST["nombre"] ?? "");
$edad = $_POST["edad"] ?? "";
$curso = $_POST["curso"] ?? "";

$cursosPermitidos = ["1° Medio", "2° Medio", "3° Medio", "4° Medio"];

// Validación básica: los campos no pueden estar vacíos.
if ($nombre === "" || $edad === "" || $curso === "") {
    header("Location: crear_estudiante.php?error=Todos los campos son obligatorios");
    exit;
}

// Validamos que la edad sea numérica.
if (!is_numeric($edad)) {
    header("Location: crear_estudiante.php?error=La edad debe ser un número");
    exit;
}

// Validamos que el curso sea uno de los cursos permitidos.
if (!in_array($curso, $cursosPermitidos)) {
    header("Location: crear_estudiante.php?error=El curso seleccionado no es válido");
    exit;
}

try {
    // Consulta preparada para insertar el estudiante.
    $sql = "INSERT INTO estudiantes (nombre, edad, curso)
            VALUES (:nombre, :edad, :curso)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ":nombre" => $nombre,
        ":edad" => $edad,
        ":curso" => $curso
    ]);

    header("Location: index.php?mensaje=Estudiante guardado correctamente");
    exit;

} catch (PDOException $error) {
    die("Error al guardar el estudiante: " . $error->getMessage());
}
?>
