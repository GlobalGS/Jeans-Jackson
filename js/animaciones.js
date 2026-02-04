document.addEventListener("DOMContentLoaded", function () {

    // --- ELEMENTOS ---
    const menu = document.getElementById("menuMobile");
    const hamburguesa = document.getElementById("hamburguesa");
    const cerrarMenu = document.getElementById("cerrarMenu");
    const modal = document.getElementById("modal");
    const productos = document.querySelectorAll(".producto");

    // --- MENU MOBILE ---
    if (hamburguesa && menu) {
        hamburguesa.onclick = () => {
            menu.classList.add("active");
            document.body.style.overflow = "hidden";
        };
    }

    if (cerrarMenu) {
        cerrarMenu.onclick = () => {
            menu.classList.remove("active");
            document.body.style.overflow = "auto";
        };
    }

    // --- LÓGICA DEL MODAL ---
    if (productos.length && modal) {
        productos.forEach(p => {
            p.onclick = () => {
                const imgSource = p.querySelector("img").src;
                const txtSource = p.querySelector("h3").textContent;
                
                document.getElementById("imgModal").src = imgSource;
                document.getElementById("tituloModal").textContent = txtSource;
                
                modal.classList.add("active");
                document.body.style.overflow = "hidden";
            };
        });
    }

    const btnCerrarModal = document.getElementById("cerrar");
    if (btnCerrarModal) {
        btnCerrarModal.onclick = () => {
            modal.classList.remove("active");
            document.body.style.overflow = "auto";
        };
    }

    // Cerrar modal al hacer clic fuera
    window.onclick = (e) => {
        if (e.target == modal) {
            modal.classList.remove("active");
            document.body.style.overflow = "auto";
        }
    };

    // --- WHATSAPP ---
    const btnOrdenar = document.getElementById("ordenar");
    if (btnOrdenar) {
        btnOrdenar.onclick = () => {
            const titulo = document.getElementById("tituloModal").textContent;
            const talla = document.getElementById("selectTalla").value;
            const brillo = document.getElementById("switchBrillo").checked ? "Con Brillos (+15k)" : "Sin Brillos";
            
            const texto = `Hola Jeans Jackson! Me interesa este producto:\n👖 *${titulo}*\n📏 Talla: ${talla}\n✨ Brillos: ${brillo}`;
            window.open(`https://wa.me/573244717420?text=${encodeURIComponent(texto)}`, '_blank');
        };
    }

    // --- ANIMACIONES SCROLL ---
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll(".animar").forEach(el => observer.observe(el));
});

