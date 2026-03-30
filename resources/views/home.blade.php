<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avança Caruaru - Ouvidoria Digital</title>
    <link rel="icon" href="{{ asset('assets/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS CDN (será substituído pelo Vite no projeto real) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for carousel and modal that complement Tailwind */
        .carousel-slide {
            transition: opacity 0.5s ease-in-out;
        }
        .carousel-slide:not(.active) {
            opacity: 0;
            pointer-events: none;
        }
        .carousel-slide.active {
            opacity: 1;
        }
        /* Hide modal initially */
        .modal-overlay {
            transition: opacity 0.3s ease;
        }
        .modal-overlay.hidden {
            display: none;
        }
        /* Scroll behavior */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="font-open-sans text-gray-800 antialiased">

<!-- HEADER -->
<header class="fixed top-0 w-full z-50 bg-[#2e6b3b] shadow-md">
    <nav class="container mx-auto px-4 py-3 flex items-center justify-between flex-wrap">
        <div class="flex items-center">
            <img src="{{ asset('assets/img/fala-caruaru.png') }}" alt="Logo Avança Caruaru" class="h-12">
        </div>

        <!-- Botão hambúrguer (mobile) -->
        <button class="block md:hidden text-white focus:outline-none" id="menu-toggle">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Menu -->
        <div class="w-full md:w-auto hidden md:flex" id="menu">
            <ul class="flex flex-col md:flex-row md:space-x-6 mt-4 md:mt-0">
                <li><a href="#apresentacao" class="text-white font-semibold hover:text-gray-200 transition">Apresentação</a></li>
                <li><a href="#como-funciona" class="text-white font-semibold hover:text-gray-200 transition">Como Funciona</a></li>
                <li><a href="#" class="text-white font-semibold hover:text-gray-200 transition">Participe</a></li>
                <li><a href="#galeria" class="text-white font-semibold hover:text-gray-200 transition">Galeria</a></li>
            </ul>
        </div>
    </nav>
</header>

<!-- Flash messages (Laravel session) -->
@if(session('success'))
    <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow-md flex items-center justify-between w-11/12 max-w-md" role="alert">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
    </div>
@endif
@if(session('error'))
    <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded shadow-md flex items-center justify-between w-11/12 max-w-md" role="alert">
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="text-red-700 font-bold">&times;</button>
    </div>
@endif

<!-- BANNER -->
<div class="mt-20 md:mt-24 bg-gray-50 py-12">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center gap-8">
        <div class="md:w-7/12 text-center md:text-left">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">
                Participe da<br> construção do<br>
                <span class="text-[#2e6b3b]">Futuro de Caruaru</span>
            </h1>
            <p class="text-lg mb-6">
                A prefeitura quer ouvir você!<br>
                Estamos construindo juntos as Leis que vão planejar e organizar os gastos e investimentos da cidade — e sua opinião é essencial nesse processo.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <a href="{{ route('inscricoes') }}" class="bg-[#2e6b3b] hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-full transition inline-block text-center">
                    Participe Aqui
                </a>
                <button type="button" id="openModalBtn" class="border border-[#2e6b3b] text-[#2e6b3b] hover:bg-[#2e6b3b] hover:text-white font-semibold py-3 px-6 rounded-full transition">
                    Consultas Itinerantes
                </button>
            </div>
        </div>
        <div class="md:w-5/12">
            <img src="{{ asset('assets/img/bonequinho.png') }}" alt="Ilustração" class="w-full max-w-md mx-auto">
        </div>
    </div>
</div>

<!-- APRESENTAÇÃO (Vídeo) -->
<section class="bg-white py-16" id="apresentacao">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <iframe width="100%" height="500" src="https://www.youtube.com/embed/odkJvpAuSu4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="rounded-lg shadow-md"></iframe>
        </div>
    </div>
</section>

<!-- APRESENTAÇÃO (Textos) -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 text-center max-w-3xl">
        <h4 class="text-[#2e6b3b] font-bold text-xl mb-3">Por que isso é importante?</h4>
        <p class="mb-8">Essas leis definem o que é prioridade, quanto será investido e como serão aplicados os recursos públicos em áreas como saúde, educação, infraestrutura, cultura e muito mais.</p>

        <h4 class="text-[#2e6b3b] font-bold text-xl mt-8 mb-3">Conheça os planos que estamos montando com sua ajuda:</h4>

        <div class="space-y-6">
            <p><span class="text-[#2e6b3b] font-bold">LDO (Lei de Diretrizes Orçamentárias):</span> Define as metas e prioridades da Prefeitura para o próximo ano.<br>
                <a href="https://caruaru.pe.gov.br/portal-da-transparencia/ldo/" target="_blank" class="text-blue-600 hover:underline">Veja os últimos documentos aqui</a></p>

            <p><span class="text-[#2e6b3b] font-bold">LOA (Lei Orçamentária Anual):</span> É o orçamento anual, com as receitas e despesas previstas para o ano seguinte.<br>
                <a href="https://caruaru.pe.gov.br/lei-orcamentaria-anual-loa-2024/" target="_blank" class="text-blue-600 hover:underline">Veja os últimos documentos aqui</a></p>

            <p><span class="text-[#2e6b3b] font-bold">PPA (Plano Plurianual):</span> Organiza os principais projetos e metas da cidade para os próximos 4 anos.<br>
                <a href="https://caruaru.pe.gov.br/portal-da-transparencia/ppa/" target="_blank" class="text-blue-600 hover:underline">Veja os últimos documentos aqui</a></p>
        </div>
    </div>
</section>

<!-- COMO FUNCIONA -->
<section id="como-funciona" class="bg-white py-16 text-center">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-montserrat text-[#2e6b3b] mb-12">Como Funciona</h2>
        <div class="flex flex-wrap justify-center gap-8">
            <a href="{{ route('inscricoes') }}" class="flex-1 min-w-[250px] max-w-[350px] bg-gray-50 p-8 rounded-lg shadow-md hover:shadow-lg transition text-gray-700 no-underline">
                <i class="fas fa-edit text-4xl text-[#2e6b3b] mb-4"></i>
                <h3 class="text-xl font-montserrat text-[#2e6b3b] mb-3">Participe Aqui</h3>
                <p>Preencha o formulário com suas informações para enviar sua opinião.</p>
            </a>
            <button id="openModalBtn2" class="flex-1 min-w-[250px] max-w-[350px] bg-gray-50 p-8 rounded-lg shadow-md hover:shadow-lg transition text-gray-700 text-left">
                <i class="fas fa-calendar text-4xl text-[#2e6b3b] mb-4"></i>
                <h3 class="text-xl font-montserrat text-[#2e6b3b] mb-3">Consultas Itinerantes</h3>
                <p>Confira as datas e locais das consultas.</p>
            </button>
        </div>
    </div>
</section>

<!-- GALERIA (Carrossel personalizado) -->
<section id="galeria" class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="relative w-full max-w-4xl mx-auto overflow-hidden rounded-lg shadow-lg">
            <!-- Slides container -->
            <div class="relative h-96 md:h-[500px]">
                @php
                    $images = [
                        'auditoria1.jpeg',
                        'auditoria2.jpeg',
                        'auditoria3.jpeg',
                        'auditoria4.jpeg',
                        'auditoria5.jpeg',
                    ];
                @endphp
                @foreach($images as $index => $image)
                    <div class="carousel-slide absolute inset-0 w-full h-full transition-opacity duration-500 {{ $loop->first ? 'active' : '' }}">
                        <img src="{{ asset('assets/img/' . $image) }}" class="w-full h-full object-cover" alt="Imagem auditoria">
                    </div>
                @endforeach
            </div>
            <!-- Controles -->
            <button id="prevSlide" class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-2 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button id="nextSlide" class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-2 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
            <!-- Indicadores -->
            <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-2">
                @foreach($images as $index => $image)
                    <button class="carousel-indicator w-2 h-2 rounded-full bg-white/50 hover:bg-white transition {{ $loop->first ? 'bg-white' : '' }}" data-slide="{{ $index }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-[#2e6b3b] text-white pt-12 pb-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between gap-8">
            <div class="md:w-1/4 text-center md:text-left">
                <a href="{{ route('login') }}">
                    <img src="https://cdn.caruaru.pe.gov.br/logos/logo_Bras%c3%a3o%20Caruaru%20-%20Branco.png" alt="Brasão de Caruaru" class="max-w-[100px] mx-auto md:mx-0">
                </a>
            </div>
            <div class="md:w-1/3 text-center md:text-left">
                <h3 class="font-montserrat text-xl mb-4">Avança Caruaru</h3>
                <p>Plataforma de Participação Social da Prefeitura de Caruaru.</p>
            </div>
            <div class="md:w-1/3 text-center md:text-left">
                <h3 class="font-montserrat text-xl mb-4">Links Úteis</h3>
                <ul class="space-y-2">
                    <li><i class="bi bi-globe mr-2"></i><a href="https://caruaru.pe.gov.br/" target="_blank" class="hover:underline"> Portal da Prefeitura de Caruaru</a></li>
                    <li><i class="bi bi-instagram mr-2"></i><a href="https://www.instagram.com/prefcaruaru/" target="_blank" class="hover:underline"> Instagram</a></li>
                    <li><i class="bi bi-youtube mr-2"></i><a href="https://www.youtube.com/@preftvof" target="_blank" class="hover:underline"> Youtube</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 mt-8 pt-6 text-center text-sm">
            <p>© 2025 Copyright | Prefeitura Municipal de Caruaru - Gerência de Tecnologia da Informação.</p>
        </div>
    </div>
</footer>

<!-- MODAL (Consultas Itinerantes) -->
<div id="modal" class="modal-overlay hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-6 relative">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-bold mx-auto">Agenda das Consultas Itinerantes</h5>
            <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <div class="sm:w-1/3 font-bold text-center sm:text-right">11 de Julho</div>
                <div class="sm:w-2/3 flex items-center border rounded shadow-sm overflow-hidden">
                    <div class="w-1 h-10 bg-[#285d35]"></div>
                    <span class="ml-3">Marco Zero</span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <div class="sm:w-1/3 font-bold text-center sm:text-right">12 de julho</div>
                <div class="sm:w-2/3 flex items-center border rounded shadow-sm overflow-hidden">
                    <div class="w-1 h-10 bg-[#285d35]"></div>
                    <span class="ml-3">Caruaru Shopping</span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <div class="sm:w-1/3 font-bold text-center sm:text-right">18 de Julho</div>
                <div class="sm:w-2/3 flex items-center border rounded shadow-sm overflow-hidden">
                    <div class="w-1 h-10 bg-[#285d35]"></div>
                    <span class="ml-3">Parque 18 de Maio</span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <div class="sm:w-1/3 font-bold text-center sm:text-right">19 de Julho</div>
                <div class="sm:w-2/3 flex items-center border rounded shadow-sm overflow-hidden">
                    <div class="w-1 h-10 bg-[#285d35]"></div>
                    <span class="ml-3">Feira do Salgado</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Mobile menu toggle
    const menuToggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('menu');
    menuToggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    // Modal functionality
    const modal = document.getElementById('modal');
    const openModalBtns = document.querySelectorAll('#openModalBtn, #openModalBtn2');
    const closeModalBtn = document.getElementById('closeModalBtn');

    function openModal() {
        modal.classList.remove('hidden');
    }
    function closeModal() {
        modal.classList.add('hidden');
    }
    openModalBtns.forEach(btn => btn.addEventListener('click', openModal));
    closeModalBtn.addEventListener('click', closeModal);
    window.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Carousel functionality
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.carousel-indicator');
    let currentSlide = 0;
    const totalSlides = slides.length;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.add('active');
            } else {
                slide.classList.remove('active');
            }
        });
        indicators.forEach((indicator, i) => {
            if (i === index) {
                indicator.classList.add('bg-white');
                indicator.classList.remove('bg-white/50');
            } else {
                indicator.classList.remove('bg-white');
                indicator.classList.add('bg-white/50');
            }
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(currentSlide);
    }

    document.getElementById('nextSlide').addEventListener('click', nextSlide);
    document.getElementById('prevSlide').addEventListener('click', prevSlide);
    indicators.forEach((indicator, idx) => {
        indicator.addEventListener('click', () => {
            currentSlide = idx;
            showSlide(currentSlide);
        });
    });

    // Auto-rotate carousel every 5 seconds (optional)
    let autoRotate = setInterval(nextSlide, 5000);
    const carouselContainer = document.querySelector('#galeria .relative');
    carouselContainer.addEventListener('mouseenter', () => clearInterval(autoRotate));
    carouselContainer.addEventListener('mouseleave', () => autoRotate = setInterval(nextSlide, 5000));
</script>

</body>

</html>
