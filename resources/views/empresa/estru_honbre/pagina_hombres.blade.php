<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barbería LASHES</title>
  <link rel="stylesheet" href="Vista/jquery/jquery-ui-1.12.1.custom/jquery-ui-1.12.1.custom/jquery-ui.min.css">
  <link rel="stylesheet" href="Vista/css/stilo/contenido st.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="Vista/jquery/jquery-3.7.1.min.js"></script>

  <script src="Vista/js/javascrip_estructora_Hobres/javas.js"></script>
  <script src="Vista/js/mustrar_servicios/mostrar.js"></script>
</head>

<body>
  <div style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
    <a href="../estructura de mujeres/pagina_mugeres.html" class="btn btn-dark btn-lg" title="Ir al módulo de hombres">
      👦 Módulo CABALLEROS
    </a>
  </div>
  <!-- menu arburger -->
  <div class="hamburger" onclick="menu_pequeno()">
    <i class="bi bi-list"></i>
  </div>
  <!-- menu -->

  <!-- <div class="sidebar">
    <a href="#inicio">INICIO</a>
    <a href="#agendar">AGENDAR CITAS</a>
    <a href="#servicios">SERVICIOS</a>
    <a href="#productos">PRODUCTOS</a>
    <a href="#ubicacion">UBICACION Y CONTACTO</a>
    <a href="#productos">QUIENES SOMOS</a>
  </div> -->

  <div class="content">
    <!-- Sección INICIO -->
    <div id="inicio" class="section text-center">
      <h1 class="display-2 text-danger">Bienvenida a Barber LASHES Secion CABALLEROS</h1>
      <h2>Tu espacio ideal para renovar tu estilo con elegancia y cuidado.</h2>
      <img src="imagenes/IMAGEN principal.jpg" class="img-fluid mt-4" alt="Interior barbería femenina">
    </div>

    <!-- Sección AGENDAR CITAS -->
    <div id="agendar" class="section">
      <h1 class="text-center mb-4 colorAgenda">Agendar tu Cita</h1>
      <form class="mx-auto" style="max-width: 500px;">
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre completo</label>
          <input type="text" class="form-control" id="nombre" required>
        </div>
        <div class="mb-3">
          <label for="fecha" class="form-label">Fecha</label>
          <input type="date" class="form-control" id="fecha" required>
        </div>
        <div class="mb-3">
          <label for="hora" class="form-label">Hora</label>
          <input type="time" class="form-control" id="hora" required>
        </div>
        <div class="mb-3">
          <label for="cabello" class="form-label">cabello</label>
          <select id="servicio" class="form-select">
            <option>✂️ Corte clásico </option>
            <option>✂️ Corte degradado (fade)</option>
            <option>✂️ Corte moderno o a la moda</option>
            <option>✂️ Arreglo de puntas</option>
          </select>
          <label for="servicio" class="form-label">servicio</label>
          <select id="servicio" class="form-select">
            <option>Diseño y perfilado de cejas</option>
            <option>Asesoría en imagen y estilo (GRATIS)</option>
          </select>

          <label for="Barba" class="form-label">Barba</label>
          <select id="servicio" class="form-select">
            <option>🪒 Afeitado al ras con navaja</option>
            <option>🪒 Perfilado de barba</option>
            <option>🪒 Recorte y diseño de barba</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success">Registrar Cita </button>
      </form>
    </div>

    <!-- Sección SERVICIOS -->
    <div id="servicios" class="section">
      <h1 class="text-center text-secondary mb-4">Nuestros Servicios</h1>
       <ul class='list-group list-group-flush' >

         <div id="todos_los_Servicios"  >
           
        </div>
        
      </ul> 



        <!-- <li class="list-group-item d-flex justify-content-between align-items-center">
          ✂️ Corte clásico
          <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          ✂️ Corte degradado (fade)
          <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          ✂️ Corte moderno o a la moda
          <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          ✂️ Arreglo de puntas
            <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            Diseño y perfilado de cejas
            <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            Asesoría en imagen y estilo (GRATIS)
            <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          🪒 Afeitado al ras con navaja
            <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          🪒 Perfilado de barba
            <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          🪒 Recorte y diseño de barba
            <a href="#agendar" class="btn btn-primary btn-sm">Agendar Servicio</a>
        </li> -->
      </ul>

    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br><br><br><br><br>
    <!-- Sección PRODUCTOS -->
    <h2>Escoje Tu Producto</h2>
    <div class="sm-12 mb-3">

      <select id="servicio" class="form-select">
        <option>Gorra Mercedes</option>
        <option>Gorra Hero</option>
        <option>Gorra Laind</option>

      </select>
    </div>
    <div id="productos" class="section">
      <h1 class="text-center text-warning mb-4">Nuestros Productos</h1>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card">
            <img src="imagenes/gorrar 1.jpeg" class="card-img-top" alt="Mercides">
            <div class="card-body">
              <h5 class="card-title">Mercides</h5>
              <p class="card-text">Formulado con ingredientes naturales para cabello suave y brillante.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <img src="imagenes/g 2.jpeg" class="card-img-top" alt="Hero">
            <div class="card-body">
              <h5 class="card-title">Hero</h5>
              <p class="card-text">Ideal para fortalecer y nutrir el cuero cabelludo.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <img src="imagenes/g3.jpeg
            " class="card-img-top" alt="Laind">
            <div class="card-body">
              <h5 class="card-title">Laind</h5>
              <p class="card-text">Recupera el cabello dañado con esta fórmula intensiva.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Sección UBICACIÓN Y CONTACTO -->
    <div id="ubicacion" class="section">
      <h1 class="text-center text-info mb-4">Ubicación y Contacto</h1>
      <div class="row">
        <div class="col-md-6">
          <h4>Dirección</h4>
          <p>Calle 123 #45-67, Ibagué, Colombia</p>
          <h4>Teléfono</h4>
          <p>+57 323 423 6976</p>
          <h4>Email</h4>
          <p>osoriogonzalezmiguelangel1@gmail.com</p>
        </div>
        <div class="col-12 mt-4">
          <h4>Ubicación en el mapa</h4>
          <iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="400" style="border:0;"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>