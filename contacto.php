<?php include 'includes/header.php'; ?>

<section class="py-5 bg-white">
    <div class="container pt-5 animate__animated animate__fadeIn">
        <h1 class="display-1 fw-black mb-0">Hablemos.</h1>
        <p class="fs-4 text-muted mt-3" style="max-width: 600px;">
            Tu contabilidad y presencia digital en manos expertas. Estamos en León, Gto.
        </p>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-5">
        
        <div class="col-lg-5 animate__animated animate__fadeInUp">
            <div class="row g-4">
                <div class="col-12">
                    <div class="p-4 rounded-5 bg-dark text-white h-100 shadow-lg position-relative overflow-hidden">
                        <h5 class="fw-bold text-primary mb-3">Ubicación</h5>
                        <p class="mb-0 opacity-75">León, Guanajuato, México.</p>
                        <p class="small opacity-50">Atención profesional presencial y remota.</p>
                        <i class="bi bi-geo-alt position-absolute end-0 bottom-0 mb-n3 me-n2 opacity-10" style="font-size: 8rem;"></i>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="p-4 rounded-5 bg-light h-100 border-0 border-start border-primary border-4">
                        <h5 class="fw-bold mb-2">Email Directo</h5>
                        <a href="mailto:leonasociados777@gmail.com" class="text-decoration-none text-dark fw-bold fs-5">leonasociados777@gmail.com</a>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="p-4 rounded-5 bg-light h-100 border-0">
                        <h5 class="fw-bold mb-3"><i class="bi bi-clock me-2 text-primary"></i>Horarios de Atención</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Lunes a Viernes</span>
                            <span class="fw-bold text-dark">9:00 AM - 7:30 PM</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span>Fines de Semana</span>
                            <span class="badge bg-warning text-dark fw-bold">PREVIA CITA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <div class="p-5 bg-white rounded-5 shadow-2xl border border-light">
                <h3 class="fw-bold mb-4">Envíanos un mensaje</h3>
                <form action="enviar.php" method="POST">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase tracking-wider">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control custom-input" placeholder="Tu nombre" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase tracking-wider">Tu Correo Electrónico</label>
                            <input type="email" name="email" class="form-control custom-input" placeholder="ejemplo@correo.com" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-uppercase tracking-wider">Teléfono / WhatsApp</label>
                            <input type="text" name="tel" class="form-control custom-input" placeholder="477 000 0000" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-uppercase tracking-wider">Asunto de Interés</label>
                            <select name="asunto" class="form-select custom-input">
                                <option value="Contabilidad">Estrategia Fiscal / SAT</option>
                                <option value="Web">Desarrollo Web & UI/UX</option>
                                <option value="Auditoria">Auditoría / Nóminas</option>
                                <option value="Presupuesto">Seguimiento de Cotización</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-uppercase tracking-wider">Mensaje</label>
                            <textarea name="mensaje" rows="4" class="form-control custom-input" placeholder="Dinos cómo podemos ayudarte..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-dark w-100 py-3 rounded-pill fw-bold text-uppercase tracking-widest hover-lift shadow">
                                Enviar Mensaje <i class="bi bi-send ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>