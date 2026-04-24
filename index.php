<?php include 'includes/header.php'; ?>

<div class="banner-modalidad shadow-sm">
    <div class="marquee fw-bold">
        <i class="bi bi-geo-alt-fill"></i> ATENCIÓN PRESENCIAL EN OFICINAS <span class="mx-5">|</span>
        <i class="bi bi-laptop"></i> SOPORTE REMOTO NACIONAL <span class="mx-5">|</span>
        <i class="bi bi-clock-history"></i> DISPONIBILIDAD 24/7 <span class="mx-5">|</span>
        <i class="bi bi-geo-alt-fill"></i> ATENCIÓN PRESENCIAL EN OFICINAS
    </div>
</div>

<header class="bg-wow py-5 position-relative shadow-lg">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 animate__animated animate__fadeIn">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill mb-3 fw-bold shadow-sm">NUEVA ERA CONTABLE 2026</span>
                <h1 class="display-3 fw-extrabold mb-4">Haz que tu nómina y tecnología <span class="text-warning">fluyan.</span></h1>
                <p class="fs-5 opacity-90 mb-5">Olvídate del SAT y los problemas de red. Somos el brazo derecho de tu empresa en contabilidad e infraestructura digital (Híbrido: Presencial y Remoto).</p>
                <div class="d-flex gap-3">
                    <button class="btn btn-warning btn-lg px-4 rounded-pill fw-bold shadow">Hablar con un experto</button>
                    <button class="btn btn-outline-light btn-lg px-4 rounded-pill">Ver servicios</button>
                </div>
            </div>

            <div class="col-lg-5 offset-lg-1">
                <div class="glass-form animate__animated animate__zoomIn shadow-lg">
                    <h4 class="fw-bold text-dark mb-4 text-center">¿Te ayudamos?</h4>
                    <form>
                        <input type="text" class="form-control mb-3" placeholder="Nombre o Empresa">
                        <input type="email" class="form-control mb-3" placeholder="Correo electrónico">
                        <select class="form-select mb-4">
                            <option selected disabled>¿Qué servicio necesitas?</option>
                            <option>Contabilidad / SAT / IMSS</option>
                            <option>Página Web / Diseño Web</option>
                            <option>Migración de Sitios / Nube</option>
                        </select>
                        <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-lg">Solicitar asesoría gratuita</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="container py-5">
    <div class="text-center my-5">
        <h2 class="fw-bold display-5">Todo lo que tu empresa necesita</h2>
        <p class="text-muted">Servicios especializados con atención personalizada.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="bento-card border-start border-primary border-5">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="icon-box"><i class="bi bi-bank"></i></div>
                        <h3>Contabilidad y SAT</h3>
                        <p>Declaraciones, impuestos y auditorías con reportes generados por IA para evitar multas.</p>
                    </div>
                    <div class="col-md-5 text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/2652/2652234.png" class="img-fluid opacity-50" style="max-height: 150px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bento-card text-center bg-dark text-white">
                <div class="icon-box mx-auto bg-primary"><i class="bi bi-code-slash text-white"></i></div>
                <h3>Web & Diseño Pro</h3>
                <p>Sitios web de alta velocidad y diseño UI/UX moderno.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bento-card shadow-lg">
                <div class="icon-box"><i class="bi bi-shield-check"></i></div>
                <h4>IMSS y Nómina</h4>
                <p>Gestión completa de altas, bajas y pagos puntuales ante el Seguro Social.</p>
            </div>
        </div>

        <div class="col-md-8">
            <div class="bento-card" style="background: linear-gradient(45deg, #ffffff, #e0e7ff);">
                <div class="icon-box"><i class="bi bi-rocket-takeoff"></i></div>
                <h4>Migración Digital</h4>
                <p>Llevamos tus sistemas locales a la nube con seguridad total y soporte técnico 24/7.</p>
            </div>
        </div>
    </div>
</section>

<section id="feedback" class="py-5 bg-light border-top">
    <div class="container py-5 text-center">
        <h2 class="fw-bold display-6 mb-4">Tu opinión nos hace mejores</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bento-card bg-white p-5 shadow-sm">
                    <div class="star-rating mb-4" id="mainRating">
                        <i class="bi bi-star rating-star" data-value="1"></i>
                        <i class="bi bi-star rating-star" data-value="2"></i>
                        <i class="bi bi-star rating-star" data-value="3"></i>
                        <i class="bi bi-star rating-star" data-value="4"></i>
                        <i class="bi bi-star rating-star" data-value="5"></i>
                    </div>
                    <input type="hidden" name="rating_value" id="rating_value" value="0">
                    <h4 id="ratingText" class="fw-bold text-primary mb-4">¡Califica nuestra atención!</h4>

                    <div class="form-group">
                        <textarea class="form-control border-0 bg-light p-3" rows="3" placeholder="Cuéntanos tu experiencia (Presencial o Remota)..."></textarea>
                        <button class="btn btn-dark mt-4 px-5 py-2 rounded-pill fw-bold">Enviar Reseña</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>