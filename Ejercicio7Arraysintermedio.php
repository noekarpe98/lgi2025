<?php
// Datos de estudiantes
$estudiantes = [
    [
        "nombre" => "Ana",
        "edad" => 20,
        "carrera" => "Ingeniería",
        "notas" => [8, 9, 7, 10]
    ],
    [
        "nombre" => "Juan",
        "edad" => 22,
        "carrera" => "Medicina",
        "notas" => [9, 6, 8, 7]
    ],
    [
        "nombre" => "Lucía",
        "edad" => 21,
        "carrera" => "Derecho",
        "notas" => [10, 9, 9, 8]
    ]
];

// Función para calcular promedio
function calcularPromedio($notas) {
    return count($notas) ? array_sum($notas) / count($notas) : 0;
}

// Calcular promedios y mejor estudiante
$mejorPromedio = -1;
$mejorEstudiante = null;
foreach ($estudiantes as &$est) {
    $est["promedio"] = calcularPromedio($est["notas"]);
    if ($est["promedio"] > $mejorPromedio) {
        $mejorPromedio = $est["promedio"];
        $mejorEstudiante = $est;
    }
}
unset($est);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Estudiantes</title>
    <link rel="stylesheet" href="Ejercicio7Arraysintermedio.css">
</head>
<body>
    <h1>Reporte de Estudiantes</h1>

    <?php foreach ($estudiantes as $est): ?>
        <div class="estudiante">
            <b>Nombre:</b> <?= $est['nombre'] ?><br>
            <b>Edad:</b> <?= $est['edad'] ?><br>
            <b>Carrera:</b> <?= $est['carrera'] ?><br>
            <b>Notas:</b> <?= implode(', ', $est['notas']) ?><br>
            <b>Promedio:</b> <?= number_format($est['promedio'], 2) ?><br>
        </div>
    <?php endforeach; ?>

    <?php if ($mejorEstudiante): ?>
        <h3>Mejor Estudiante: <?= $mejorEstudiante['nombre'] ?> con promedio <?= number_format($mejorEstudiante['promedio'], 2) ?></h3>
    <?php endif; ?>
</body>
</html>
