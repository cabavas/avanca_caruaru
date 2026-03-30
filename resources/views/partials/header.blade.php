<header class="w-full z-50 bg-[#2e6b3b] shadow-md">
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

<script>
    // Toggle menu mobile
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('menu');
    toggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>
