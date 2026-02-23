

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <header class="hero-section text-center">
        <div class="container">
            <h4 class="text-uppercase mb-3 accent-text">Metodología</h4>
            <h1 class="display-3">NUESTRO <span class="accent-text">PROCESO</span></h1>
        </div>
    </header>

    <!-- Introducción -->
    <section class="section-padding">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="text-body-large">Nuestra metodología de trabajo está diseñada para garantizar la coherencia, la calidad y el cumplimiento de los plazos en cada proyecto. No dejamos nada al azar.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8 Pasos & Timeline -->
    <section class="section-padding section-bg-gray">
        <div class="container">
            <div class="row g-0">
                <?php 
                $steps = [
                    ['title' => 'Investigación', 'desc' => 'Entendemos tu mercado, competencia y objetivos.'],
                    ['title' => 'Estrategia', 'desc' => 'Definimos el camino crítico para el éxito del proyecto.'],
                    ['title' => 'Wireframing', 'desc' => 'Estructuramos la experiencia de usuario sin distracciones.'],
                    ['title' => 'Diseño UI', 'desc' => 'Aplicamos la capa visual siguiendo los más altos estándares.'],
                    ['title' => 'Desarrollo', 'desc' => 'Traducimos el diseño en código limpio y eficiente.'],
                    ['title' => 'Testing', 'desc' => 'Validamos cada funcionalidad en múltiples dispositivos.'],
                    ['title' => 'Entrega', 'desc' => 'Lanzamiento oficial y capacitación de tu equipo.'],
                    ['title' => 'Soporte', 'desc' => 'Acompañamiento continuo para mejoras y mantenimiento.']
                ];
                ?>
                
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 mb-5">
                    <div class="d-flex align-items-start px-4">
                        <div class="display-4 fw-bold me-4" style="color: var(--nexa-accent); line-height: 1;">0<?php echo e($index+1); ?></div>
                        <div>
                            <h3 class="mb-2"><?php echo e($step['title']); ?></h3>
                            <p><?php echo e($step['desc']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Timeline (Visual representation) -->
    <section class="section-padding overflow-hidden">
        <div class="container">
            <div class="text-center mb-5">
                <h2>LÍNEA DE TIEMPO</h2>
            </div>
            <div class="row text-center position-relative">
                <div class="col-3 border-top pt-4 border-2 border-dark">
                    <h5>Semana 1-2</h5>
                    <p class="text-body-small">Discovery & Plan</p>
                </div>
                <div class="col-3 border-top pt-4 border-2 border-dark">
                    <h5>Semana 3-5</h5>
                    <p class="text-body-small">Design Phase</p>
                </div>
                <div class="col-3 border-top pt-4 border-2 border-dark">
                    <h5>Semana 6-10</h5>
                    <p class="text-body-small">Development</p>
                </div>
                <div class="col-3 border-top pt-4 border-2 border-dark">
                    <h5>Semana 11+</h5>
                    <p class="text-body-small">Launch & Grow</p>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.nexa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\nexa-studio\resources\views/process.blade.php ENDPATH**/ ?>