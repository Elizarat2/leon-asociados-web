<footer class="bg-dark text-white text-center py-5 mt-5 border-top border-primary border-4">
        <div class="container">
            <h5 class="fw-bold mb-3">LEÓN <span class="text-primary">&</span> ASOCIADOS S.C.</h5>
            <p class="mb-0 opacity-75">&copy; <?php echo date("Y"); ?> - Despacho Contable e Informático</p>
            <small class="text-muted">Servicios Profesionales de Contaduría Senior y Desarrollo Front-End</small>
        </div>
    </footer>

    <a href="https://wa.link/qlfaab" 
       class="whatsapp-float animate__animated animate__backInUp" 
       target="_blank" 
       rel="noopener noreferrer">
        <i class="bi bi-whatsapp"></i>
        <span class="tooltip-wa">¿Dudas? Chatea con nosotros</span>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.rating-star');
        const ratingInput = document.getElementById('rating_value');
        const ratingText = document.getElementById('ratingText');
        
        if(stars.length > 0) { // Solo si existen las estrellas en la página
            const messages = { 1: "Podemos mejorar mucho", 2: "Servicio regular", 3: "Buen servicio", 4: "Muy buena atención", 5: "¡Excelente, León & Asociados!" };
            stars.forEach((star, index) => {
                star.addEventListener('mouseover', () => highlightStars(index + 1));
                star.addEventListener('mouseout', () => highlightStars(ratingInput.value));
                star.addEventListener('click', () => {
                    const val = index + 1;
                    ratingInput.value = val;
                    ratingText.innerText = messages[val];
                    ratingText.classList.add('animate__animated', 'animate__pulse');
                    setTimeout(() => ratingText.classList.remove('animate__pulse'), 500);
                    fixStars(val);
                });
            });
        }
        function highlightStars(val) {
            stars.forEach((s, i) => {
                s.classList.replace(i < val ? 'bi-star' : 'bi-star-fill', i < val ? 'bi-star-fill' : 'bi-star');
                s.style.color = i < val ? "#fbbf24" : "#cbd5e1";
            });
        }
        function fixStars(val) {
            stars.forEach((s, i) => {
                s.classList.toggle('active', i < val);
            });
        }
    });
    </script>

    <script>
    function actualizarCarrito() {
        let total = 0;
        let listadoHtml = "";
        let listaTextoWA = "";
        
        // Buscamos todos los checkboxes que tengan la clase .check-item (la que usamos en presupuestos.php)
        const seleccionados = document.querySelectorAll('.check-item:checked');
        
        if (seleccionados.length === 0) {
            listadoHtml = '<p class="small opacity-50">Selecciona servicios para ver el desglose...</p>';
        } else {
            seleccionados.forEach(el => {
                const precio = parseInt(el.value);
                const nombre = el.dataset.name;
                total += precio;
                
                listadoHtml += `
                    <div class="d-flex justify-content-between align-items-center mb-2 animate__animated animate__fadeIn">
                        <span class="small fw-bold">${nombre}</span>
                        <span class="small text-warning">$${precio.toLocaleString()}</span>
                    </div>`;
                listaTextoWA += `- ${nombre} ($${precio.toLocaleString()})%0A`;
            });
        }

        // Actualizamos los IDs que pusimos en presupuestos.php
        const displayTotal = document.getElementById('totalDisplay');
        const displayLista = document.getElementById('lista-carrito');

        if(displayTotal) displayTotal.innerText = '$' + total.toLocaleString();
        if(displayLista) displayLista.innerHTML = listadoHtml;
        
        window.mensajeWhatsApp = listaTextoWA;
    }

    // Listener para los cambios
    document.addEventListener('change', function(e) {
        if(e.target.classList.contains('check-item')) {
            actualizarCarrito();
        }
    });

    function enviarCotizacion() {
        const total = document.getElementById('totalDisplay').innerText;
        if(total === "$0") {
            alert("Por favor selecciona al menos un servicio.");
            return;
        }
        const intro = `Hola León %26 Asociados, me interesa el siguiente plan:%0A%0A`;
        const final = `%0ATotal Estimado: ${total}`;
        window.location.href = `https://wa.link/qlfaab?text=${intro}${window.mensajeWhatsApp}${final}`;
    }
    </script>
</body>
</html>