<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Crear Cuenta - Barbería LASHES</title>
  <link rel="stylesheet" href="Vista/css/css_logi/ingreso.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>

<body id="ima" class="bg-cover bg-center h-screen" style="background-image: url('Vista/imagenes/fondo 4.jpg');">

  
  <div class="form-container">
    <h2 class="text-center text-primary mb-4">Crear Cuenta</h2>

    <form action="index.php?accion=crearCuenta2" method="post">
      <!-- Nombre completo -->
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre completo</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
      </div>

      <!-- apellido completo -->
      <div class="mb-3">
        <label for="Apellido" class="form-label">Apellido completo</label>
        <input type="text" class="form-control" id="Apellido" name="Apellido" required>
      </div>

      <!-- Correo electrónico -->
      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>

      <!-- Teléfono -->
      <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="tel" class="form-control" id="telefono" name="telefono">
      </div>

      <!-- Número de identificación -->
      <div class="mb-3">
        <label for="identificacion" class="form-label">Número de Identificación</label>
        <input type="text" class="form-control" id="identificacion" name="identificacion" required>
      </div>

      <!-- Contraseña -->
      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" autocomplete="new-password" class="form-control" id="password" name="password" required>
      </div>

      <!-- Botón para crear cuenta -->
      <!-- <button type="submit" class="btn btn-success w-100">Crear Cuenta</button> -->
      <input type="submit" class="btn btn-success w-100" value="Crear Cuenta">
    </form>
  </div>

  

</body>

</html>