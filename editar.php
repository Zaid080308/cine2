<?php
$conexion = new mysqli("localhost", "root", "", "practica");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID inválido.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $pelicula = $_POST['pelicula'];
    $precio = floatval($_POST['sala']);
    $boletos = intval($_POST['boletos']);
    $llevaNinos = $_POST['llevaNinos'] ?? 'no';
    $cantidadNinos = intval($_POST['cantidadNinos'] ?? 0);

    if ($boletos < 1) {
        die("Debe ingresar al menos un boleto.");
    }

    if ($llevaNinos === 'si') {
        if ($cantidadNinos < 1 || $cantidadNinos >= $boletos) {
            die("La cantidad de niños debe ser al menos 1 y menor que la cantidad total de boletos.");
        }
    } else {
        $cantidadNinos = 0;
    }

    $boletosNino = $cantidadNinos;
    $boletosAdulto = $boletos - $boletosNino;

    if ($precio == 75) $precioSalaTexto = "Normal";
    elseif ($precio == 110) $precioSalaTexto = "3D";
    elseif ($precio == 145) $precioSalaTexto = "VIP";
    else $precioSalaTexto = "Desconocida";

    $subtotal = ($boletosAdulto * $precio) + ($boletosNino * ($precio * 0.85));
    $iva = $subtotal * 0.16;
    $total = $subtotal + $iva;
    $stmt = $conexion->prepare("UPDATE cine SET nombre=?, peli=?, sala=?, boletos_adultos=?, boletos_ninos=?, subtotal=?, iva=?, total=? WHERE id=?");
    $stmt->bind_param("sssiiiddi", $nombre, $pelicula, $precioSalaTexto, $boletosAdulto, $boletosNino, $subtotal, $iva, $total, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: consultar.php");
    exit;
}

$resultado = $conexion->query("SELECT * FROM cine WHERE id = $id");
if ($resultado->num_rows == 0) {
    die("Registro no encontrado.");
}
$row = $resultado->fetch_assoc();
$boletosTotal = $row['boletos_adultos'] + $row['boletos_ninos'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Editar Ticket</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      padding: 20px;
    }
    h2 {
      color: #c00;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 10px;
      max-width: 450px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 4px;
    }
    button {
      margin-top: 15px;
      padding: 10px 15px;
      border: none;
      background: #c00;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background: #900;
    }
  </style>
</head>
<body>

<h2> Cine</h2>

<form method="post" >
  <label>Nombre:</label>
  <input type="text" name="nombre" required value="<?= htmlspecialchars($row['nombre']) ?>" />

  <label>Película:</label>
  <select name="pelicula" required>
    <option value="">Selecciona una película</option>
    <?php
      $peliculas = ["Avatar", "Avengers: Endgame", "Interestelar", "El Rey León", "Spider-Man: No Way Home", "Toy Story 4", "Joker", "Frozen II", "Black Panther", "Mario Bros"];
      foreach ($peliculas as $pelicula) {
          $selected = $row['peli'] === $pelicula ? 'selected' : '';
          echo "<option value=\"$pelicula\" $selected>$pelicula</option>";
      }
    ?>
  </select>

  <label>Tipo de Sala:</label>
  <select id="sala" name="sala" required>
    <option value="">Selecciona una sala</option>
    <option value="75" <?= $row['sala'] == 'Normal' ? 'selected' : '' ?>>Normal ($75)</option>
    <option value="110" <?= $row['sala'] == '3D' ? 'selected' : '' ?>>3D ($110)</option>
    <option value="145" <?= $row['sala'] == 'VIP' ? 'selected' : '' ?>>VIP ($145)</option>
  </select>

  <label>Número de boletos:</label>
  <input type="number" id="boletos" name="boletos" min="1" required value="<?= $boletosTotal ?>" />

  <div id="seccionNinos" style="display:none;">
    <label>Lleva niños:</label>
    <select id="llevaNinos" name="llevaNinos">
      <option value="no" <?= $row['boletos_ninos'] > 0 ? '' : 'selected' ?>>No</option>
      <option value="si" <?= $row['boletos_ninos'] > 0 ? 'selected' : '' ?>>Sí</option>
    </select>

    <div id="campoNinos" style="display:none;">
      <label>¿Cuántos niños?</label>
      <input type="number" id="cantidadNinos" name="cantidadNinos" min="1" value="<?= $row['boletos_ninos'] ?>" />
    </div>
  </div>

  <button type="submit">Actualizar</button>
  
</form>

<script>
  const boletosInput = document.getElementById('boletos');
  const llevaNinosSelect = document.getElementById('llevaNinos');
  const seccionNinos = document.getElementById('seccionNinos');
  const campoNinos = document.getElementById('campoNinos');
  const cantidadNinosInput = document.getElementById('cantidadNinos');

  function mostrarSecciones() {
    const boletos = parseInt(boletosInput.value);
    if (boletos > 1) {
      seccionNinos.style.display = 'block';
      if (llevaNinosSelect.value === 'si') {
        campoNinos.style.display = 'block';
      } else {
        campoNinos.style.display = 'none';
      }
    } else {
      seccionNinos.style.display = 'none';
      campoNinos.style.display = 'none';
    }
  }

  boletosInput.addEventListener('input', mostrarSecciones);
  llevaNinosSelect.addEventListener('change', mostrarSecciones);
  window.addEventListener('load', mostrarSecciones);

  function validarFormulario() {
    const boletos = parseInt(boletosInput.value);
    const llevaNinos = llevaNinosSelect.value;
    const cantidadNinos = parseInt(cantidadNinosInput.value) || 0;

    if (isNaN(boletos) || boletos < 1) {
      alert("Por favor, ingresa un número válido de boletos.");
      return false;
    }

    if (llevaNinos === 'si') {
      if (cantidadNinos < 1) {
        alert("Debes ingresar al menos 1 niño si seleccionaste 'Sí'.");
        return false;
      }

      if (cantidadNinos >= boletos) {
        alert("La cantidad de niños debe ser menor que la cantidad de boletos. Debe haber al menos 1 adulto.");
        return false;
      }
    }

    return true;
  }
</script>

</body>
</html>
