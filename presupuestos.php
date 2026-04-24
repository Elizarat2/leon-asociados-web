<?php include 'includes/header.php'; ?>

<section class="py-5 bg-white overflow-hidden">
    <div class="container pt-5">
        <div class="row align-items-center">
            <div class="col-lg-7 animate__animated animate__fadeInLeft">
                <h6 class="text-primary fw-bold text-uppercase tracking-widest mb-3">Custom Quote 2026</h6>
                <h1 class="display-2 fw-black mb-4">Cotiza tu éxito <br><span class="text-outline">Digital & Fiscal</span></h1>
            </div>
            <div class="col-lg-5 animate__animated animate__fadeInRight d-none d-lg-block">
                <p class="lead text-muted border-start border-primary border-4 ps-4">
                    Selecciona múltiples servicios para armar un paquete integral. Entre más robusto sea tu plan, más sólida será tu estructura.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <form id="cotizadorForm">
        <div class="row g-5">

            <div class="col-lg-8">

                <div class="mb-5">
                    <h3 class="fw-bold mb-4 d-flex align-items-center text-dark">
                        <span class="badge bg-dark me-3 rounded-0">01</span> Contaduría Senior
                    </h3>
                    <div class="row g-3">
                        <?php
                        $contables = [
                            ["Estrategia Fiscal Anual", "Planificación para reducir carga tributaria legalmente.", 2500],
                            ["Nómina & IMSS (1-5 emp)", "Cálculo de cuotas, altas, bajas y timbrado.", 1800],
                            ["Declaración Mensual SAT", "Cálculo de impuestos (ISR/IVA) e informativas.", 1200],
                            ["Auditoría de Cumplimiento", "Revisión preventiva para evitar multas de autoridad.", 3500],
                            ["Defensa y Atención de Multas", "Representación ante requerimientos o sanciones.", 5000],
                            ["Gestión de Firma & CSD", "Trámites de certificados y sellos digitales.", 1000],
                            ["Cierre Anual Financiero", "Estados financieros completos y declaración anual.", 4500],
                            ["Regularización Fiscal", "Corrección de omisiones de años anteriores (por año).", 6000],
                            ["Asesoría RESICO", "Control específico para el régimen simplificado.", 800],
                            ["Cumplimiento REPSE", "Gestión mensual de cumplimiento de subcontratación.", 2200]
                        ];
                        foreach ($contables as $c): ?>
                            <div class="col-md-6">
                                <label class="custom-card p-4 d-block h-100">
                                    <input type="checkbox" class="d-none check-item" value="<?= $c[2] ?>" data-name="<?= $c[0] ?>">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold fs-5 text-dark"><?= $c[0] ?></span>
                                        <i class="bi bi-plus-circle icon-action"></i>
                                    </div>
                                    <p class="small text-muted mb-0"><?= $c[1] ?></p>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-5">
                    <h3 class="fw-bold mb-4 d-flex align-items-center text-primary">
                        <span class="badge bg-primary me-3 rounded-0">02</span> Front-End & UX/UI
                    </h3>
                    <div class="row g-3">
                        <?php
                        $web = [
                            ["Landing Page High-End", "Diseño único enfocado 100% en ventas.", 8500],
                            ["Sitio Web Corporativo", "Hasta 8 secciones con arquitectura SEO/UX.", 18500],
                            ["E-commerce Profesional", "Tienda completa con pasarela y catálogo.", 32000],
                            ["Optimización Core Web Vitals", "Aceleración de carga y rendimiento móvil.", 4500],
                            ["Diseño de Interfaz (UI)", "Prototipado en Figma de alta fidelidad.", 9000],
                            ["Mantenimiento & Soporte", "Actualizaciones técnicas mensuales (Iguala).", 2500],
                            ["Integración de API/CRM", "Conexión con sistemas de gestión externos.", 7500],
                            ["Micro-Interacciones Pro", "Efectos visuales tipo Apple/Estudio Merca.", 3000]
                        ];
                        foreach ($web as $w): ?>
                            <div class="col-md-6">
                                <label class="custom-card p-4 d-block h-100 border-primary-subtle">
                                    <input type="checkbox" class="d-none check-item" value="<?= $w[2] ?>" data-name="<?= $w[0] ?>">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold fs-5 text-primary"><?= $w[0] ?></span>
                                        <i class="bi bi-plus-circle icon-action"></i>
                                    </div>
                                    <p class="small text-muted mb-0"><?= $w[1] ?></p>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sticky-top" style="top: 110px;">
                    <div class="bg-dark text-white p-5 rounded-5 shadow-lg position-relative overflow-hidden">
                        <h4 class="fw-bold mb-4 border-bottom border-secondary pb-3 d-flex justify-content-between">
                            Tu Plan <span><i class="bi bi-cart3"></i></span>
                        </h4>

                        <div id="lista-carrito" class="mb-4" style="max-height: 250px; overflow-y: auto;">
                            <p class="small opacity-50">Selecciona servicios para ver el desglose...</p>
                        </div>

                        <div class="pt-3 border-top border-secondary">
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <span class="text-uppercase tracking-widest small opacity-50">Total Estimado</span>
                                    <div class="display-5 fw-black text-warning" id="totalDisplay">$0</div>
                                </div>
                                <div class="text-end small opacity-50 mb-1">MXN</div>
                            </div>
                        </div>

                        <button type="button" onclick="enviarCotizacion()" class="btn btn-warning w-100 py-3 mt-4 rounded-pill fw-bold text-uppercase hover-lift">
                            Enviar a WhatsApp
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</section>

<?php include 'includes/footer.php'; ?>