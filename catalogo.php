<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo | Jeans Jackson</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<header class="header">
    <div class="header-container">

        <img src="img/logo.png" class="logo" alt="Logo">
        
        <!-- BOTÓN ATRÁS -->
        <a href="index.php" class="btn-atras">← Volver</a>

    </div>
</header>

<main class="main">

    <section id="productos" class="seccion animar">
        <h2>Catálogo</h2>

        <div class="grid-productos">
            <?php
            for ($i = 1; $i <= 18; $i++) {
                echo '
                <div class="producto animar">
                    <img src="img/producto'.$i.'.jpeg" alt="Producto '.$i.'">
                    <h3>Producto '.$i.'</h3>
                </div>';
            }
            ?>
        </div>
    </section>

</main>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-contenido">

        <!-- BOTÓN CERRAR -->
        <span class="cerrar" id="cerrar">✖</span>

        <img id="imgModal" alt="Producto">

        <div class="info">
            <h2 id="tituloModal"></h2>

            <p>Talla</p>
            <select id="selectTalla">
                <?php
                for ($t = 6; $t <= 24; $t += 2) {
                    echo "<option>$t</option>";
                }
                ?>
            </select>

            <p>Brillos (+15.000 COP)</p>
            <label class="switch">
                <input type="checkbox" id="switchBrillo">
                <span class="slider"></span>
            </label>

            <button class="ordenar" id="ordenar">
                Ordenar por WhatsApp
            </button>
        </div>

    </div>
</div>

<!-- WHATSAPP -->
<a class="whatsapp-float" href="https://wa.me/573244717420" target="_blank">
    <img class="whats-logo" src="img/whatsLogo.png" alt="WhatsApp">
    WhatsApp
</a>

<!-- JS -->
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
