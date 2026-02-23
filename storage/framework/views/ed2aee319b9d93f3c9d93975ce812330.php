

<?php $__env->startSection('cta'); ?>
    <!-- Overriding global CTA to have a simplified version for contact page if needed, 
         but the request mentions CTA secundaria and CTA final in contact page. -->
    <section class="section-padding" style="background-color: var(--nexa-black); color: white;">
        <div class="container text-center">
            <h2 class="mb-4">¿PREFIERES UNA LLAMADA?</h2>
            <p class="mb-5 text-body-large">Agenda una consultoría gratuita de 15 minutos.</p>
            <a href="#" class="btn btn-nexa-primary">Agendar Ahora</a>
        </div>
    </section>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('cta'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <header class="hero-section text-center">
        <div class="container">
            <h4 class="text-uppercase mb-3 accent-text">Hablemos</h4>
            <h1 class="display-3">CONTACTO</h1>
        </div>
    </header>

    <!-- Introducción & Formulario -->
    <section class="section-padding">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h2>ESTAMOS AQUÍ PARA <span class="accent-text">ESCUCHARTE.</span></h2>
                    <p class="my-4">Cuéntanos sobre tu proyecto, tus retos y tus metas. Nuestro equipo de expertos se pondrá en contacto contigo en menos de 24 horas.</p>
                    
                    <div class="mt-5">
                        <div class="mb-4">
                            <h4 class="h6 text-uppercase fw-bold accent-text">Email</h4>
                            <p class="h5">hola@nexastudio.com</p>
                        </div>
                        <div class="mb-4">
                            <h4 class="h6 text-uppercase fw-bold accent-text">Teléfono</h4>
                            <p class="h5">+123 456 7890</p>
                        </div>
                        <div>
                            <h4 class="h6 text-uppercase fw-bold accent-text">Horario</h4>
                            <p class="h5">Lun - Vie: 9:00 - 18:00</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <form id="contactForm" class="nexa-card nexa-card-gray">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nombre Completo</label>
                                <input type="text" class="form-control p-3 shadow-sm" placeholder="Ej: Juan Pérez" required style="border-radius: 12px;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" class="form-control p-3 shadow-sm" placeholder="juan@ejemplo.com" required style="border-radius: 12px;">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Servicio de Interés</label>
                                <select class="form-select p-3 shadow-sm" required style="border-radius: 12px;">
                                    <option value="" selected disabled>Selecciona una opción</option>
                                    <option value="branding">Branding</option>
                                    <option value="web">Diseño Web</option>
                                    <option value="digital">Estrategia Digital</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Mensaje</label>
                                <textarea class="form-control p-3 shadow-sm" rows="5" placeholder="¿En qué podemos ayudarte?" required style="border-radius: 12px;"></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-nexa-primary w-100 py-3">Enviar Mensaje</button>
                            </div>
                        </div>
                        <div id="formFeedback" class="mt-3 p-3 text-center d-none" style="background-color: #d1fae5; color: #065f46; font-weight: 600;">
                            ¡Mensaje enviado con éxito! Nos contactaremos pronto.
                        </div>
                    </form>
                </div>

    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validación extra si fuera necesario, aunque 'required' ya hace el trabajo
            const feedback = document.getElementById('formFeedback');
            feedback.classList.remove('d-none');
            
            // Limpiar formulario
            this.reset();
            
            // Ocultar mensaje después de 5 segundos
            setTimeout(() => {
                feedback.classList.add('d-none');
            }, 5000);
        });
    </script>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.nexa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\nexa-studio\resources\views/contact.blade.php ENDPATH**/ ?>