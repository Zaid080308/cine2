<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$baseDatos = "practica";

$conexion = new mysqli($host, $usuario, $contrasena, $baseDatos);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $pelicula = $precioSala = "";
$boletosAdulto = $boletosNino = 0;
$subtotal = $iva = $total = 0.00;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $pelicula = $_POST['pelicula'];
    $precio = floatval($_POST['sala']);
    $boletos = intval($_POST['boletos']);
    $llevaNinos = $_POST['llevaNinos'] ?? 'no';
    $cantidadNinos = intval($_POST['cantidadNinos'] ?? 0);

    if ($boletos < 1) {
        $errores[] = "Debes ingresar al menos 1 boleto.";
    }

    if ($llevaNinos === 'si') {
        if ($cantidadNinos < 1) {
            $errores[] = "Debes ingresar al menos 1 niño si marcaste que llevas niños.";
        } elseif ($cantidadNinos >= $boletos) {
            $errores[] = " La cantidad de niños debe ser menor al total de boletos.";
        }
    } else {
        $cantidadNinos = 0;
    }

    if ($precio == 75) {
        $precioSala = "Normal";
    } elseif ($precio == 110) {
        $precioSala = "3D";
    } elseif ($precio == 145) {
        $precioSala = "VIP";
    } else {
        $precioSala = "Desconocida";
    }

    if (empty($errores)) {
        $boletosNino = $cantidadNinos;
        $boletosAdulto = $boletos - $boletosNino;

        $total = ($boletosAdulto * $precio) + ($boletosNino * ($precio * 0.85));
        $iva = $total * 0.16;
        $subtotal  = $total - $iva;

        $stmt = $conexion->prepare("INSERT INTO cine (nombre, peli, sala, boletos_adultos, boletos_ninos, subtotal, iva, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiiddd", $nombre, $pelicula, $precioSala, $boletosAdulto, $boletosNino, $subtotal, $iva, $total);
        $stmt->execute();
        $stmt->close();
    }
}

$conexion->close();

$imagenesPeliculas = [
    "Avatar" => "https://upload.wikimedia.org/wikipedia/en/d/d7/Avatar_%282009_film%29_poster.jpg",
    "Avengers: Endgame" => "https://upload.wikimedia.org/wikipedia/en/0/0d/Avengers_Endgame_poster.jpg",
    "Interestelar" => "https://upload.wikimedia.org/wikipedia/en/b/bc/Interstellar_film_poster.jpg",
    "El Rey León" => "https://upload.wikimedia.org/wikipedia/en/3/3d/The_Lion_King_poster.jpg",
    "Spider-Man: No Way Home" => "https://upload.wikimedia.org/wikipedia/en/0/00/Spider-Man_No_Way_Home_poster.jpg",
    "Toy Story 4" => "https://upload.wikimedia.org/wikipedia/en/0/0b/Toy_Story_4_poster.jpg",
    "Joker" => "https://upload.wikimedia.org/wikipedia/en/e/e1/Joker_%282019_film%29_poster.jpg",
    "Frozen II" => "https://upload.wikimedia.org/wikipedia/en/0/05/Frozen_II_poster.jpg",
    "Black Panther" => "https://upload.wikimedia.org/wikipedia/en/9/9f/Black_Panther_%28film%29_poster.jpg",
    "Mario Bros" => "https://upload.wikimedia.org/wikipedia/en/4/44/The_Super_Mario_Bros._Movie_poster.jpg"
];

$imagenPelicula = $imagenesPeliculas[$pelicula] ?? "https://cdn-icons-png.flaticon.com/512/4072/4072349.png"; // imagen genérica
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ticket de Compra</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 30px;
      background-color: #f0f0f0;
    }
    .ticket {
      background-color: white;
      padding: 20px;
      max-width: 500px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      margin-bottom: 20px;
      text-align: center;
    }
    .error {
      color: red;
      font-weight: bold;
      background: #ffe6e6;
      padding: 10px;
      border-radius: 5px;
      max-width: 500px;
      margin-bottom: 20px;
    }
    .logo {
      width: 100px;
      margin-bottom: 15px;
    }
    .poster {
      width: 250px;
      border-radius: 10px;
      margin-top: 15px;
      box-shadow: 0 0 5px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>

<?php if (!empty($errores)): ?>
  <div class="error">
    <?php foreach ($errores as $error): ?>
      <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (empty($errores) && $_SERVER['REQUEST_METHOD'] == 'POST'): ?>
  <div class="ticket">

    <img src="https://cdn-icons-png.flaticon.com/512/837/837560.png" alt="Logo Cine" class="logo">

    <h2>Ticket de Compra</h2>

    <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
    <p><strong>Película:</strong> <?= htmlspecialchars($pelicula) ?></p>
    <img src="<?= htmlspecialchars($imagenPelicula) ?>" alt="Póster de la película" class="poster">
    <p><strong>Sala:</strong> <?= htmlspecialchars($precioSala) ?></p>
    <p><strong>Boletos adultos:</strong> <?= $boletosAdulto ?></p>
    <p><strong>Boletos niños (15% descuento):</strong> <?= $boletosNino ?></p>
    <p><strong>Subtotal:</strong> $<?= number_format($subtotal, 2) ?> MXN</p>
    <p><strong>IVA (16%):</strong> $<?= number_format($iva, 2) ?> MXN</p>
    <p><strong>Total a pagar:</strong> $<?= number_format($total, 2) ?> MXN</p>
  </div>
<?php endif; ?>

</body>
</html>