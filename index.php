<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeans Jackson</title>

    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<header class="header">
    <div class="header-container">

        <div class="logos">
          <img src="img/logo.png" class="logo" alt="Logo principal">
          <img src="img/logoKlosther.png" class="logo-klosther" alt="Logo Klosther">
        </div>
        <!-- MENU DESKTOP -->
        <nav class="menu-desktop">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="#quienes-somos">Quienes somos</a>
        </nav>

        <!-- REDES SOCIALES -->
        <div class="header-social">
            <a href="https://maps.app.goo.gl/BELFtFDJn2c4wGdC9" target="_blank">
                <img src="img/ubi.png" alt="Ubicación">
            </a>

            <a href="https://maps.app.goo.gl/BELFtFDJn2c4wGdC9" target="_blank">
                <img src="img/instagram.png" alt="Instagram">
            </a>

            <a href="https://www.facebook.com/confeccions.jacksonklosther" target="_blank">
                <img src="img/facebook.png" alt="Facebook">
            </a>

            <a href="https://www.tiktok.com/@jackson.jeans" target="_blank">
                <img src="img/tiktok.png" alt="TikTok">
            </a>
        </div>

        <!-- HAMBURGUESA -->
        <div class="hamburguesa" id="hamburguesa">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>
</header>


<!-- MENU MOBILE -->
<nav class="menu-mobile" id="menuMobile">
    <div class="cerrar-menu" id="cerrarMenu">✖</div>
    <img src="img/logo.png" class="logo-menu" alt="Logo">
   
    <a href="index.php">Inicio</a>
    <a href="catalogo.php">Catálogo</a>
    <a href="#quienes-somos">Quienes somos</a>
    
    <div class="menu-social">
    <a href="https://maps.app.goo.gl/BELFtFDJn2c4wGdC9" target="_blank">
        <img src="img/ubi.png" alt="Ubicación">
    </a>

    <a href="https://www.instagram.com/jeansjackson_/?hl=en" target="_blank">
        <img src="img/instagram.png" alt="Instagram">
    </a>

    <a href="https://www.facebook.com/confeccions.jacksonklosther" target="_blank">
        <img src="img/facebook.png" alt="Facebook">
    </a>

    <a href="https://www.tiktok.com/@jackson.jeans" target="_blank">
        <img src="img/tiktok.png" alt="TikTok">
    </a>
</div>
</nav>

<main class="main">

    <section class="hero animar">
        <h1>JEANS JACKSON</h1>
        SOMOS FABRICANTES
        <a class="btn" href="#productos">Ver productos</a>
    </section>

    <section id="productos" class="seccion animar">
        <h2>Top Productos</h2>

        <div class="grid-productos">
            <?php
            for ($i = 1; $i <= 6; $i++) {
                echo '
                <div class="producto destacado">
                    <img src="img/producto'.$i.'.jpeg">
                    <h3>Producto '.$i.'</h3>
                </div>';
            }
            ?>
        </div>

        <div class="ver-mas">
            <a href="catalogo.php">Ver catálogo completo</a>
        </div>
    </section>

    <section id="quienes-somos" class="empresa animar">
        <h2>¿Quiénes somos?</h2>
        <p>Somos Jeans Jackson, calidad premium en toda Colombia. Marca Colombiana con más de 27 años en el mercado.</p>
        </p>📍ubicación: Calle 3ra an 5-44 barrio pescadero | Cucuta | Norte de Santander | Colombia </p>
       
    </section>

</main>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-contenido">
        <span class="cerrar" id="cerrar">✖</span>

        <img id="imgModal">

        <div class="info">
            <h2 id="tituloModal"></h2>

            <p>Talla</p>
            <select id="selectTalla">
                <?php for($i=6;$i<=24;$i+=2) echo "<option>$i</option>"; ?>
            </select>

            <p>Brillos (+15.000)</p>
            <label class="switch">
                <input type="checkbox" id="switchBrillo">
                <span class="slider"></span>
            </label>

            <button class="ordenar" id="ordenar">Ordenar por WhatsApp</button>
        </div>
    </div>
</div>


<a class="whatsapp-float" href="https://wa.me/573244717420" target="_blank">
    <img src="img/whatsLogo.png" class="whats-logo">
    WhatsApp
</a>

<script src="js/animaciones.js"></script>
<script>
    let ubicacionPrincipal = window.pageYOffset;
    const header = document.querySelector(".header");

    window.onscroll = function() {
        let desplazamientoActual = window.pageYOffset;

        // Si bajamos (scroll down)
        if (ubicacionPrincipal < desplazamientoActual) {
            header.classList.add("header-oculto"); // Esconde el header
        } 
        // Si subimos (scroll up)
        else {
            header.classList.remove("header-oculto"); // Muestra el header
        }

        ubicacionPrincipal = desplazamientoActual;
    }
</script>
</body>
</html>
