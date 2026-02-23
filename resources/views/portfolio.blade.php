@extends('layouts.nexa')

@section('content')
    <!-- Hero Section -->
    <header class="hero-section text-center">
        <div class="container">
            <h4 class="text-uppercase mb-3 accent-text">Nuestro Trabajo</h4>
            <h1 class="display-3">CASOS DE <span class="accent-text">ÉXITO</span></h1>
        </div>
    </header>

    <!-- Filtros -->
    <section class="py-5 border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center gap-3 filter-button-group">
                <button class="btn btn-nexa-primary active" data-filter="all">Todos</button>
                <button class="btn btn-outline-dark border-2" data-filter="branding">Branding</button>
                <button class="btn btn-outline-dark border-2" data-filter="web">Web Design</button>
                <button class="btn btn-outline-dark border-2" data-filter="apps">Apps</button>
                <button class="btn btn-outline-dark border-2" data-filter="advertising">Advertising</button>
            </div>
        </div>
    </section>

    <!-- Grid de Proyectos (9) -->
    <section class="section-padding">
        <div class="container">
            <div class="row g-4" id="portfolio-grid">
                @php 
                $projects = [
                    ['img' => 'https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&q=80&w=600', 'client' => 'MODERN TECH', 'cat' => 'UI/UX Design', 'slug' => 'web'],
                    ['img' => 'https://images.unsplash.com/photo-1523726491678-bf852e717f6a?auto=format&fit=crop&q=80&w=600', 'client' => 'CREATIVE LAB', 'cat' => 'Branding', 'slug' => 'branding'],
                    ['img' => 'https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&q=80&w=600', 'client' => 'URBAN WEAR', 'cat' => 'Web Design', 'slug' => 'web'],
                    ['img' => 'https://images.unsplash.com/photo-1541462608141-ad60397d4bc7?auto=format&fit=crop&q=80&w=600', 'client' => 'GLOBAL FOOD', 'cat' => 'Marketing', 'slug' => 'advertising'],
                    ['img' => 'https://images.unsplash.com/photo-1509395062183-67c5ad6faff9?auto=format&fit=crop&q=80&w=600', 'client' => 'ECO HOUSE', 'cat' => 'Art Direction', 'slug' => 'branding'],
                    ['img' => 'https://images.unsplash.com/photo-1551033406-611cf9a28f67?auto=format&fit=crop&q=80&w=600', 'client' => 'VELOCITY', 'cat' => 'Mobile App', 'slug' => 'apps'],
                    ['img' => 'https://images.unsplash.com/photo-1545235617-9465d2a55698?auto=format&fit=crop&q=80&w=600', 'client' => 'NIGHTINGALE', 'cat' => 'Identity', 'slug' => 'branding'],
                    ['img' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=600', 'client' => 'HORIZON', 'cat' => 'Strategy', 'slug' => 'advertising'],
                    ['img' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&q=80&w=600', 'client' => 'ZENITH', 'cat' => 'Visual Arts', 'slug' => 'branding'],
                ];
                @endphp

                @foreach($projects as $project)
                <div class="col-md-4 portfolio-item" data-category="{{ $project['slug'] }}">
                    <div class="nexa-card nexa-card-image shadow-sm">
                        <div style="background: url('{{ $project['img'] }}') center/cover; height: 350px;"></div>
                        <div class="p-4 bg-white">
                            <h4 class="h5">{{ $project['client'] }}</h4>
                            <p class="text-body-small mb-0 text-uppercase" style="letter-spacing: 2px; font-size: 11px; color: var(--nexa-gray-dark)">{{ $project['cat'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .portfolio-item {
            transition: all 0.4s ease;
        }
        .portfolio-item.hidden {
            display: none;
            opacity: 0;
            transform: scale(0.8);
        }
        .filter-button-group .btn.active {
            background-color: var(--nexa-accent) !important;
            color: white !important;
            border-color: var(--nexa-accent) !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.filter-button-group button');
            const items = document.querySelectorAll('.portfolio-item');

            buttons.forEach(button => {
                button.addEventListener('click', () => {
                    // Actualizar botones
                    buttons.forEach(btn => {
                        btn.classList.remove('active', 'btn-nexa-primary');
                        btn.classList.add('btn-outline-dark');
                    });
                    button.classList.add('active', 'btn-nexa-primary');
                    button.classList.remove('btn-outline-dark');

                    const filter = button.getAttribute('data-filter');

                    items.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 10);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 400);
                        }
                    });
                });
            });
        });
    </script>
@endsection

