<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Asignación Semana 4</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    
    <?php
    
    $curso = htmlspecialchars($_GET['curso'] ?? "");

    require 'conexionBD.php';

    
    if ($curso != '') {
        $stmt = $pdo->query("SELECT * FROM Estudiantes WHERE curso = '$curso'");
    } else {
        $stmt = $pdo->query("SELECT * FROM Estudiantes");
    }

    $estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    

    <header>
        <h1>Sistema de Control Académico</h1>
    </header>

    <main>
        <h2>Listado de estudiante</h2>
        
        <p> Si desea filtrar por curso, modifique la URL agregando: <strong> ?curso=NombreDelCurso </strong> por ejemplo: <strong> ?curso=Ingles </strong> </p>

         <?php if (count($estudiantes) > 0): ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Curso</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estudiantes as $estudiante): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($estudiante['id']); ?></td>
                            <td><?php echo htmlspecialchars($estudiante['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($estudiante['curso']); ?></td>
                            
                            <td class="<?php echo ($estudiante['nota'] >= 70) ? 'aprobado' : 'reprobado'; ?>">
                                <?php echo htmlspecialchars($estudiante['nota']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>
            <p>Lo sentimos, para el curso buscado no se encontraron registros en la base de datos.</p>
        <?php endif; ?>
    </main>


</body>
</html>
