<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Level · Todos los proyectos</title>
    <!-- Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Animaciones personalizadas */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        
        .project-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .project-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 30px 40px -20px rgba(0, 0, 0, 0.6);
        }
        
        .gradient-border {
            position: relative;
            border: double 1px transparent;
            background-image: linear-gradient(#0f1117, #0f1117), 
                            linear-gradient(to right, #3b82f6, #8b5cf6);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }
        
        /* Filtro activo */
        .filter-active {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
            border: none;
        }
        
        /* Overlay animado para las cards */
        .card-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);
        }
    </style>
</head>
<body class="bg-gray-950 text-gray-200 font-sans">

    <!-- NAVBAR (igual que la página principal) -->
    <nav class="fixed top-0 w-full z-50 backdrop-blur-md bg-gray-950/70 border-b border-gray-800/50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-2 text-2xl font-bold tracking-tight">
                <span class="text-blue-500 text-3xl">•</span>
                <span class="bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">NEW LEVEL</span>
            </div>
            <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-300">
                <a href="index.html" class="hover:text-blue-400 transition-colors duration-300">Inicio</a>
                <a href="index.html#servicios" class="hover:text-blue-400 transition-colors duration-300">Servicios</a>
                <a href="#proyectos" class="text-blue-400 border-b-2 border-blue-400 pb-1">Proyectos</a>
                <a href="index.html#contacto" class="hover:text-blue-400 transition-colors duration-300">Contacto</a>
            </div>
            <a href="index.html#contacto" class="hidden md:block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-semibold transition-all">Cotizar ahora</a>
            <button class="md:hidden text-gray-300 text-2xl"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <!-- HERO DE LA PÁGINA DE PROYECTOS -->
    <section class="pt-32 pb-16 bg-gradient-to-b from-gray-900 to-gray-950">
        <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
            <span class="text-blue-400 font-semibold uppercase tracking-wider text-sm">Nuestro portafolio</span>
            <h1 class="text-5xl md:text-6xl font-extrabold mt-4 mb-6">
                <span class="bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">Todos los proyectos</span>
            </h1>
            <p class="text-gray-400 text-xl max-w-3xl mx-auto">Explora más de 120+ soluciones digitales que han transformado negocios en diversas industrias.</p>
            
            <!-- Estadísticas rápidas -->
            <div class="flex flex-wrap justify-center gap-12 mt-12">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-400">120+</div>
                    <div class="text-gray-500 text-sm uppercase tracking-wider mt-1">Proyectos completados</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-400">15</div>
                    <div class="text-gray-500 text-sm uppercase tracking-wider mt-1">Industrias</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-400">98%</div>
                    <div class="text-gray-500 text-sm uppercase tracking-wider mt-1">Clientes satisfechos</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FILTROS DE PROYECTOS -->
    <section class="py-8 border-y border-gray-800 sticky top-16 bg-gray-950/95 backdrop-blur-sm z-40">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-wrap justify-center gap-3" data-aos="fade-up">
                <button class="filter-btn filter-active px-6 py-2 rounded-full text-sm font-medium transition-all" data-filter="all">Todos</button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-medium transition-all bg-gray-800 hover:bg-gray-700 text-gray-300" data-filter="web">Desarrollo Web</button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-medium transition-all bg-gray-800 hover:bg-gray-700 text-gray-300" data-filter="software">Software a Medida</button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-medium transition-all bg-gray-800 hover:bg-gray-700 text-gray-300" data-filter="mobile">Mobile Apps</button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-medium transition-all bg-gray-800 hover:bg-gray-700 text-gray-300" data-filter="cloud">Cloud & DevOps</button>
                <button class="filter-btn px-6 py-2 rounded-full text-sm font-medium transition-all bg-gray-800 hover:bg-gray-700 text-gray-300" data-filter="ecommerce">E-commerce</button>
            </div>
        </div>
    </section>

    <!-- GRID COMPLETO DE PROYECTOS (12 proyectos con variedad) -->
    <section id="proyectos" class="py-16 bg-gray-950">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Grid de proyectos -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Proyecto 1 - Web -->
                <div class="project-item web" data-category="web">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/3b82f6?text=Fintech+Dashboard" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Fintech Dashboard">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">Web App</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-blue-400 transition-colors">Fintech Dashboard</h3>
                            <p class="text-gray-400 text-sm mb-4">Plataforma de análisis financiero en tiempo real con gráficos interactivos y alertas inteligentes.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">React</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">D3.js</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Node.js</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-blue-400 hover:text-blue-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 2 - Software -->
                <div class="project-item software" data-category="software">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/8b5cf6?text=ERP+Constructora" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="ERP Constructora">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-full">Software</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-400 transition-colors">ERP para Constructoras</h3>
                            <p class="text-gray-400 text-sm mb-4">Sistema integral de gestión de obras, compras, presupuestos y recursos humanos.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Python</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Django</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">PostgreSQL</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-indigo-400 hover:text-indigo-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 3 - E-commerce -->
                <div class="project-item ecommerce" data-category="ecommerce">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/ec4899?text=Marketplace+Moda" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Marketplace Moda">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-pink-600 text-white text-xs font-bold px-3 py-1 rounded-full">E-commerce</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-pink-400 transition-colors">Marketplace de Moda</h3>
                            <p class="text-gray-400 text-sm mb-4">Plataforma multimarca con +200 vendedores y pasarela de pagos integrada.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Next.js</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Stripe</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">MongoDB</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-pink-400 hover:text-pink-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 4 - Mobile -->
                <div class="project-item mobile" data-category="mobile">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/10b981?text=Salud+App" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="App Salud">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full">Mobile</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-emerald-400 transition-colors">App para Clínicas</h3>
                            <p class="text-gray-400 text-sm mb-4">Gestión de turnos, historias clínicas y telemedicina con videoconsultas.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Flutter</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Firebase</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">WebRTC</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 5 - Cloud -->
                <div class="project-item cloud" data-category="cloud">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/f59e0b?text=Cloud+Migration" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Cloud Migration">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-3 py-1 rounded-full">Cloud</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-amber-400 transition-colors">Migración Cloud</h3>
                            <p class="text-gray-400 text-sm mb-4">Infraestructura escalable en AWS para empresa de logística con alta disponibilidad.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">AWS</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Kubernetes</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Terraform</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-amber-400 hover:text-amber-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 6 - Web -->
                <div class="project-item web" data-category="web">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/3b82f6?text=Plataforma+Educativa" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Plataforma Educativa">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">Web App</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-blue-400 transition-colors">Plataforma Educativa</h3>
                            <p class="text-gray-400 text-sm mb-4">LMS con cursos interactivos, videoconferencias y gamificación para +10k estudiantes.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Vue.js</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Laravel</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">MySQL</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-blue-400 hover:text-blue-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 7 - Software -->
                <div class="project-item software" data-category="software">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/8b5cf6?text=Sistema+Logístico" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Sistema Logístico">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-full">Software</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-400 transition-colors">Sistema de Ruteo Inteligente</h3>
                            <p class="text-gray-400 text-sm mb-4">Optimización de rutas con machine learning para flotas de reparto.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Python</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">TensorFlow</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">FastAPI</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-indigo-400 hover:text-indigo-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 8 - Mobile -->
                <div class="project-item mobile" data-category="mobile">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/ec4899?text=AR+Inmobiliaria" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="AR Inmobiliaria">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-pink-600 text-white text-xs font-bold px-3 py-1 rounded-full">Mobile</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-pink-400 transition-colors">AR para Inmobiliaria</h3>
                            <p class="text-gray-400 text-sm mb-4">Visualización de propiedades en 3D con realidad aumentada para iOS y Android.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Unity</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">ARKit</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">ARCore</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-pink-400 hover:text-pink-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 9 - E-commerce -->
                <div class="project-item ecommerce" data-category="ecommerce">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/10b981?text=Grocery+Delivery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Grocery Delivery">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full">E-commerce</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-emerald-400 transition-colors">Grocery Delivery App</h3>
                            <p class="text-gray-400 text-sm mb-4">Plataforma de delivery de supermercados con seguimiento en tiempo real.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">React Native</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Node.js</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Socket.io</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 10 - Cloud -->
                <div class="project-item cloud" data-category="cloud">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/f59e0b?text=DevOps+Pipeline" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="DevOps Pipeline">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-3 py-1 rounded-full">Cloud</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-amber-400 transition-colors">CI/CD Pipeline</h3>
                            <p class="text-gray-400 text-sm mb-4">Automatización de despliegues para startup tecnológica con GitHub Actions.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Docker</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Jenkins</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">AWS</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-amber-400 hover:text-amber-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 11 - Web -->
                <div class="project-item web" data-category="web">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/3b82f6?text=Booking+Platform" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Booking Platform">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">Web App</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-blue-400 transition-colors">Plataforma de Reservas</h3>
                            <p class="text-gray-400 text-sm mb-4">Sistema de reservas para hoteles con calendario en tiempo real y pagos.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Angular</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Express</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">MongoDB</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-blue-400 hover:text-blue-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 12 - Software -->
                <div class="project-item software" data-category="software">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/8b5cf6?text=CRM+Personalizado" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="CRM Personalizado">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-full">Software</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-400 transition-colors">CRM a Medida</h3>
                            <p class="text-gray-400 text-sm mb-4">Sistema de gestión de clientes con automatización de marketing y reportes.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Ruby on Rails</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">PostgreSQL</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Redis</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-indigo-400 hover:text-indigo-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 13 - Mobile (adicional) -->
                <div class="project-item mobile" data-category="mobile">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/ec4899?text=Fitness+Tracker" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Fitness Tracker">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-pink-600 text-white text-xs font-bold px-3 py-1 rounded-full">Mobile</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-pink-400 transition-colors">Fitness Tracker App</h3>
                            <p class="text-gray-400 text-sm mb-4">App de entrenamiento personal con rutinas, seguimiento y comunidad.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Kotlin</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Swift</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Firebase</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-pink-400 hover:text-pink-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 14 - Cloud -->
                <div class="project-item cloud" data-category="cloud">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/f59e0b?text=Serverless+API" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Serverless API">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-3 py-1 rounded-full">Cloud</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-amber-400 transition-colors">Arquitectura Serverless</h3>
                            <p class="text-gray-400 text-sm mb-4">API escalable con AWS Lambda y DynamoDB para app de mensajería.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">AWS Lambda</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">API Gateway</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">DynamoDB</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-amber-400 hover:text-amber-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Proyecto 15 - E-commerce -->
                <div class="project-item ecommerce" data-category="ecommerce">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden border border-gray-800 project-card group cursor-pointer">
                        <div class="relative h-56 overflow-hidden">
                            <img src="https://placehold.co/600x400/1e1b4b/10b981?text=B2B+Platform" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="B2B Platform">
                            <div class="absolute inset-0 card-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-emerald-600 text-white text-xs font-bold px-3 py-1 rounded-full">E-commerce</div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-emerald-400 transition-colors">Plataforma B2B</h3>
                            <p class="text-gray-400 text-sm mb-4">Marketplace mayorista con gestión de inventario y cotizaciones.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Vue.js</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">Node.js</span>
                                <span class="text-xs bg-gray-800 text-gray-300 px-2 py-1 rounded">MySQL</span>
                            </div>
                            <a href="#" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 text-sm font-medium">Ver caso de estudio <i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PAGINACIÓN (simulada) -->
            <div class="flex justify-center mt-16 gap-2">
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-600 text-white">1</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 hover:bg-gray-700 transition-colors">2</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 hover:bg-gray-700 transition-colors">3</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 hover:bg-gray-700 transition-colors">4</a>
                <span class="w-10 h-10 flex items-center justify-center text-gray-500">...</span>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 hover:bg-gray-700 transition-colors">12</a>
            </div>
        </div>
    </section>

    <!-- CTA FINAL -->
    <section class="py-20 bg-gradient-to-r from-blue-900/20 to-indigo-900/20 border-t border-gray-800">
        <div class="max-w-4xl mx-auto px-6 text-center" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">¿Tienes un proyecto en mente?</h2>
            <p class="text-gray-400 text-lg mb-8">Hablemos y llevemos tu idea al siguiente nivel con New Level.</p>
            <a href="index.html#contacto" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-semibold transition-all text-lg glow-on-hover">
                <i class="fas fa-rocket"></i> Iniciar proyecto
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-gray-800 py-10 bg-gray-950">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-gray-500 text-sm">
            <div class="flex items-center gap-2">
                <span class="text-blue-500 text-xl">•</span>
                <span class="font-bold text-gray-300">NEW LEVEL</span> <span class="hidden md:inline">|</span> <span class="md:ml-2">© 2025 Todos los derechos reservados.</span>
            </div>
            <div class="flex gap-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-blue-400 text-xl"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="hover:text-blue-400 text-xl"><i class="fab fa-github"></i></a>
                <a href="#" class="hover:text-blue-400 text-xl"><i class="fab fa-x-twitter"></i></a>
                <a href="#" class="hover:text-blue-400 text-xl"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inicializar AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });

        // Sistema de filtros para proyectos
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const projectItems = document.querySelectorAll('.project-item');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remover clase activa de todos los botones
                    filterButtons.forEach(btn => {
                        btn.classList.remove('filter-active', 'bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'text-white');
                        btn.classList.add('bg-gray-800', 'text-gray-300');
                    });
                    
                    // Añadir clase activa al botón clickeado
                    this.classList.remove('bg-gray-800', 'text-gray-300');
                    this.classList.add('filter-active', 'bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'text-white');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Filtrar proyectos
                    projectItems.forEach(item => {
                        if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                            item.style.display = 'block';
                            // Animación de entrada
                            item.style.animation = 'fadeIn 0.5s ease';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .glow-on-hover:hover {
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
        }
    </style>
</body>
</html>