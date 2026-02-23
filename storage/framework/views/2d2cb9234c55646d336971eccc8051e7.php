

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-3 fw-bold mb-4">DISEÑO QUE <br><span class="accent-text">TRANSFORMA.</span></h1>
                    <p class="text-body-large mb-5 pe-lg-5">Creamos soluciones digitales que impulsan tu negocio al siguiente nivel con un enfoque en diseño de alta gama.</p>
                    <a href="<?php echo e(route('portfolio')); ?>" class="btn btn-nexa-primary">Ver Proyectos</a>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-mockup-wrapper">
                        <div class="hero-mockup-target shadow-lg border-0" style="background: url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&q=80&w=800') center/cover no-repeat;">
                            <!-- La imagen de fondo ahora es el mockup profesional -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Qué Hacemos (Grid) -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h4 class="text-uppercase mb-3" style="color: var(--nexa-accent)">Nuestra Expertise</h4>
                <h2>¿QUÉ HACEMOS?</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="nexa-card nexa-card-gray text-center">
                        <div class="mb-4"><i class="bi bi-palette h1"></i></div>
                        <h3>Branding</h3>
                        <p class="text-body-small">Identidad visual que cuenta la historia de tu marca de manera única y coherente.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="nexa-card nexa-card-gray text-center">
                        <div class="mb-4"><i class="bi bi-laptop h1"></i></div>
                        <h3>DISEÑO WEB</h3>
                        <p class="text-body-small">Sitios web intuitivos, rápidos y optimizados para convertir visitantes en clientes.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="nexa-card nexa-card-gray text-center">
                        <div class="mb-4"><i class="bi bi-megaphone h1"></i></div>
                        <h3>Marketing</h3>
                        <p class="text-body-small">Estrategias digitales enfocadas en el crecimiento y posicionamiento de tu negocio.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Proceso (8 pasos) - Simplifying to grid for readability -->
    <section class="section-padding bg-dark text-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-4">NUESTRO PROCESO</h2>
                <div class="row row-cols-2 row-cols-md-4 g-4 mt-4">
                    <?php 
                    $steps = ['Investigación', 'Estrategia', 'Wireframing', 'Diseño UI', 'Desarrollo', 'Testing', 'Entrega', 'Soporte'];
                    ?>
                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col text-center">
                            <h4 class="accent-text display-6 fw-bold">0<?php echo e($index + 1); ?></h4>
                            <p class="h6"><?php echo e($step); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Portafolio Destacado -->
    <section class="section-padding">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h4 class="text-uppercase mb-3" style="color: var(--nexa-accent)">Impacto Visual</h4>
                    <h2>PORTAFOLIO DESTACADO</h2>
                </div>
                <a href="<?php echo e(route('portfolio')); ?>" class="btn btn-nexa-primary">Ver Todo</a>
            </div>
            <div class="row g-4">
                <?php 
                $portfolioImgs = [
                    'https://images.unsplash.com/photo-1522542550221-31fd19575a2d?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1547658719-da2b51169166?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&q=80&w=800'
                ];
                ?>
                <?php $__currentLoopData = $portfolioImgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4">
                    <div class="nexa-card nexa-card-image">
                        <div style="background: url('<?php echo e($img); ?>') center/cover; height: 300px;"></div>
                        <div class="p-4">
                            <h4>Case Study 0<?php echo e($index + 1); ?></h4>
                            <p class="text-body-small mb-0">Branding & Web Design</p>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Por Qué Elegirnos -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div style="background: url('https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80&w=800') center/cover; height: 400px; border-radius: 8px;" class="shadow"></div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h2 class="mb-4">¿POR QUÉ ELEGIRNOS?</h2>
                    <div class="mb-4">
                        <h4>Resultados Medibles</h4>
                        <p>No solo diseñamos páginas bonitas, creamos herramientas de negocio eficientes.</p>
                    </div>
                    <div class="mb-4">
                        <h4>Atención Personalizada</h4>
                        <p>Tu proyecto es único, y nuestro enfoque también lo es. Estamos contigo en cada paso.</p>
                    </div>
                    <div>
                        <h4>Calidad Premium</h4>
                        <p>Cuidamos hasta el último píxel para asegurar una experiencia de usuario superior.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.nexa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\nexa-studio\resources\views/home.blade.php ENDPATH**/ ?>