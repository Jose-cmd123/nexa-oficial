<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXA STUDIO — Diseño Web</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/nexa.css')); ?>">
    
    <style>
        /* Navbar specific for layout */
        .navbar-brand img { height: 40px; }
        .footer-logo img { height: 32px; filter: brightness(0) invert(1); }
    </style>
</head>
<body>

    <!-- Navbar Component -->
    <nav class="navbar navbar-expand-lg navbar-nexa sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('home')); ?>">
                <div class="logo-container">
                    <span class="logo-nexa">NE<span class="logo-x-arrow">X</span>A</span>
                    <span class="logo-studio">STUDIO</span>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">Quiénes somos</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('services') ? 'active' : ''); ?>" href="<?php echo e(route('services')); ?>">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('portfolio') ? 'active' : ''); ?>" href="<?php echo e(route('portfolio')); ?>">Portafolio</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('process') ? 'active' : ''); ?>" href="<?php echo e(route('process')); ?>">Proceso</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>" href="<?php echo e(route('contact')); ?>">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- CTA Section (Global) -->
    <?php $__env->startSection('cta'); ?>
    <section class="section-padding" style="background-color: var(--nexa-accent); color: white;">
        <div class="container text-center">
            <h2 class="mb-4">¿Listo para llevar tu marca al siguiente nivel?</h2>
            <p class="mb-5 text-body-large">Hablemos de tu próximo proyecto digital.</p>
            <a href="<?php echo e(route('contact')); ?>" class="btn btn-nexa-primary bg-dark border-dark">Empecemos Ahora</a>
        </div>
    </section>
    <?php echo $__env->yieldSection(); ?>

    <!-- Footer Component -->
    <footer class="footer-nexa">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-logo mb-4 fw-bold h4">NEXA STUDIO</div>
                    <p class="text-body-small" style="color: var(--nexa-gray)">
                        Transformamos visiones en experiencias digitales memorables a través de un diseño estratégico y profesional.
                    </p>
                </div>
                <div class="col-lg-2 offset-lg-1 col-6 mb-4">
                    <h4 class="h6 text-white mb-4">PÁGINAS</h4>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('about')); ?>">Nosotros</a></li>
                        <li><a href="<?php echo e(route('services')); ?>">Servicios</a></li>
                        <li><a href="<?php echo e(route('portfolio')); ?>">Portafolio</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6 mb-4">
                    <h4 class="h6 text-white mb-4">OFICINA</h4>
                    <p class="text-body-small" style="color: var(--nexa-gray)">
                        Av. Central 123<br>
                        Edificio Digital, Local 4<br>
                        Ciudad Global
                    </p>
                </div>
                <div class="col-lg-3">
                    <h4 class="h6 text-white mb-4">CONTACTO</h4>
                    <ul class="list-unstyled">
                        <li><a href="mailto:hola@nexastudio.com">hola@nexastudio.com</a></li>
                        <li><a href="tel:+123456789">+123 456 789</a></li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: var(--nexa-gray-dark)">
            <div class="row pt-4">
                <div class="col-md-6">
                    <p class="text-body-small m-0" style="color: var(--nexa-gray-dark)">
                        &copy; <?php echo e(date('Y')); ?> NEXA STUDIO. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\nexa-studio\resources\views/layouts/nexa.blade.php ENDPATH**/ ?>