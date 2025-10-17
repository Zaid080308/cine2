<?php
$servername = "localhost";
$username = "root";  
$password = "";     
$dbname = "practica"; 
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_GET['eliminar'])) {
    $idEliminar = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM cine WHERE id = ?");
    $stmt->bind_param("i", $idEliminar);
    $stmt->execute();
    $stmt->close();
    header("Location: consultar.php");
    exit;
}

$result = $conn->query("SELECT * FROM cine ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Tickets Registrados</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #1c1c1c, #3b0a45);
            color: #fff;
            margin: 0;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #ff3366;
            font-size: 32px;
            margin-bottom: 30px;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #2a2a2a;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background: #ff3366;
            color: #fff;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background: #383838;
        }

        tr:hover {
            background: #4b164c;
            transition: 0.3s;
        }

        td {
            color: #eee;
        }

        a {
            text-decoration: none;
            color: #ff6699;
            font-weight: bold;
        }

        a:hover {
            color: #ff99bb;
            text-decoration: underline;
        }

        .btn-volver {
            display: inline-block;
            margin-top: 25px;
            background: #ff3366;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 16px;
            text-decoration: none;
            transition: 0.3s;
            text-align: center;
        }

        .btn-volver:hover {
            background: #cc0044;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        @media (max-width: 800px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
        }

        @media (max-width: 500px) {
            body {
                padding: 15px;
            }
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tickets Registrados</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Película</th>
                <th>Sala</th>
                <th>Boletos Adultos</th>
                <th>Boletos Niños</th>
                <th>Subtotal</th>
                <th>IVA</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['peli']) ?></td>
                    <td><?= htmlspecialchars($row['sala']) ?></td>
                    <td><?= $row['boletos_adultos'] ?></td>
                    <td><?= $row['boletos_ninos'] ?></td>
                    <td>$<?= number_format($row['subtotal'], 2) ?></td>
                    <td>$<?= number_format($row['iva'], 2) ?></td>
                    <td><strong>$<?= number_format($row['total'], 2) ?></strong></td>
                    <td>
                        <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> |
                        <a href="consultar.php?eliminar=<?= $row['id'] ?>" onclick="return confirm('¿Quieres eliminar este ticket?');"> Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10">No hay tickets registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div style="text-align:center;">
        <a href="index.html" class="btn-volver">Volver al inicio</a>
    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>