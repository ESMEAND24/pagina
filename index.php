<?php
$PageTitle = "COBAEH - Sistema de Gestión Escolar";
include '../resources/templates/head.html';
include '../resources/templates/header.html';
?>

<main class="main">
    <section id="about" class="about py-5">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-6 text-center" data-aos="zoom-out">
                    <img src="assets/img/cobaeh_portada.jpg" class="img-fluid device-img shadow-lg" alt="COBAEH Plantel Tepojaco" style="border-radius: 20px;">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <span class="tech-tag" style="background: #e3f2fd; color: #1565c0; padding: 5px 15px; border-radius: 50px; font-weight: bold;">Plataforma Digital</span>
                    <h2 class="display-5 fw-bold mt-2">COBAEH Plantel Tepojaco</h2>
                    <p class="lead fst-italic text-secondary">"Bachillerato que transforma vidas."</p>
                    <p style="font-size: 1.1rem; line-height: 1.8;">
                        Nuestra plataforma digital <strong>optimiza</strong> el flujo de información académica y administrativa. Diseñada para conectar a docentes, alumnos y personal administrativo, facilitando el seguimiento escolar y garantizando la transparencia en los procesos educativos del Plantel Tepojaco.
                    </p>
                    
                    <div class="row mt-5">
                        <div class="col-4">
                            <div class="stat-box text-center">
                                <strong class="d-block h3 mb-0" style="color: #0fb980;">100%</strong>
                                <small class="text-uppercase opacity-50">Eficiencia</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-box text-center">
                                <strong class="d-block h3 mb-0" style="color: #0fb980;">Digital</strong>
                                <small class="text-uppercase opacity-50">Gestión</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-box text-center">
                                <strong class="d-block h3 mb-0" style="color: #0fb980;">24/7</strong>
                                <small class="text-uppercase opacity-50">Acceso</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="mision-vision" class="py-5" style="background-color: #ffffff;">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="p-5 shadow-sm h-100" style="border-radius: 30px; border-left: 10px solid #0fb980; background: #f9fffb; transition: transform 0.3s;">
                        <div class="d-flex align-items-center mb-4">
                            <i class="bi bi-mortarboard-fill fs-1 me-3" style="color: #0fb980;"></i>
                            <h3 class="fw-bold m-0 text-dark">Nuestra Misión</h3>
                        </div>
                        <p class="text-secondary" style="font-size: 1.1rem; text-align: justify;">
                            Proporcionar una educación media superior de calidad que promueva el desarrollo integral de los jóvenes de Tepojaco, utilizando herramientas tecnológicas avanzadas para optimizar el aprendizaje y la administración escolar.
                        </p>
                    </div>
                </div>

                <div class="col-lg-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-5 shadow-sm h-100" style="border-radius: 30px; border-left: 10px solid #ffc107; background: #fffdf5; transition: transform 0.3s;">
                        <div class="d-flex align-items-center mb-4">
                            <i class="bi bi-graph-up-arrow fs-1 me-3" style="color: #ffc107;"></i>
                            <h3 class="fw-bold m-0 text-dark">Nuestra Visión</h3>
                        </div>
                        <p class="text-secondary" style="font-size: 1.1rem; text-align: justify;">
                            Ser el plantel referente en innovación educativa dentro del estado de Hidalgo para el 2030, consolidando un ecosistema digital que permita la excelencia académica y la formación de ciudadanos competitivos y éticos.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold" style="color: #0fb980;">Servicios Digitales</h2>
                <p class="text-secondary">Accede a las herramientas de gestión del Plantel Tepojaco</p>
            </div>

            <div class="row gy-4 justify-content-center">
                
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item p-5 shadow-sm text-center h-100" style="background: #fff; border-radius: 25px; border-bottom: 5px solid #0fb980; transition: all 0.3s ease;">
                        <div class="icon-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #e6f7f2; border-radius: 50%;">
                            <i class="bi bi-person-plus-fill fs-1" style="color: #0fb980;"></i>
                        </div>
                        <h4 class="fw-bold">Registrar Usuario</h4>
                        <p class="text-secondary small">¿Eres alumno o docente de nuevo ingreso? Crea tu cuenta aquí para acceder al portal.</p>
                        <a href="Registro_usuario.php" class="btn btn-outline-success rounded-pill mt-3 px-4 fw-bold">Registra</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-item p-5 shadow-sm text-center h-100" style="background: #fff; border-radius: 25px; border-bottom: 5px solid #12d392; transition: all 0.3s ease;">
                        <div class="icon-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #f0fdf9; border-radius: 50%;">
                            <i class="bi bi-journal-check fs-1" style="color: #12d392;"></i>
                        </div>
                        <h4 class="fw-bold">Calificaciones</h4>
                        <p class="text-secondary small">Consulta tu historial académico y boletas parciales de manera inmediata.</p>
                        <a href="login.php" class="btn btn-outline-success rounded-pill mt-3 px-4 fw-bold">Consultar</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-item p-5 shadow-sm text-center h-100" style="background: #fff; border-radius: 25px; border-bottom: 5px solid #20c997; transition: all 0.3s ease;">
                        <div class="icon-circle mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #e9fcf7; border-radius: 50%;">
                            <i class="bi bi-calendar3 fs-1" style="color: #20c997;"></i>
                        </div>
                        <h4 class="fw-bold">Horarios</h4>
                        <p class="text-secondary small">Revisa la asignación de grupos, aulas y horarios para el ciclo escolar actual.</p>
                        <a href="login.php" class="btn btn-outline-success rounded-pill mt-3 px-4 fw-bold">Ver Horarios</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <style>
        .service-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(15, 185, 128, 0.1) !important;
        }
        .icon-circle i {
            transition: transform 0.3s ease;
        }
        .service-item:hover .icon-circle i {
            transform: scale(1.1);
        }
    </style>
</main>

<?php
include '../resources/templates/footer.html';
include '../resources/templates/scripts.html';
include '../resources/templates/fin.html';
?>