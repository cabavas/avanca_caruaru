<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta Pública - Login</title>
    <!-- Tailwind CSS (via CDN ou Vite - aqui usamos CDN para simplificar, mas o usuário pode integrar com Vite depois) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- FavIcon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}">
    <style>
        :root {
            --cor-principal: #285d35;
            --cor-principal-escura: #1b4024;
        }

        /* Custom styles que não podem ser expressas apenas com utilitários Tailwind */
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--cor-principal) 0%, var(--cor-principal-escura) 100%);
        }
        .border-primary {
            border-color: var(--cor-principal);
        }
        .focus\:ring-primary:focus {
            --tw-ring-color: var(--cor-principal);
        }
        .btn-submit:hover {
            background-color: var(--cor-principal-escura);
        }
        /* Para manter o estilo do botão, podemos usar classes Tailwind, mas mantemos como fallback */
    </style>
</head>

<body class="bg-gray-100 font-sans antialiased">

<main id="secaoprincipal" class="bg-green-700 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        {{-- Alertas usando sessão do Laravel --}}
        @if(session('success'))
            <div id="success-alert" class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.remove()">
                        <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.03a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </span>
            </div>
        @endif

        @if(session('error'))
            <div id="error-alert" class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.remove()">
                        <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.03a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                    </span>
            </div>
        @endif

        <section class="flex items-center justify-center min-h-screen py-12">
            <div class="max-w-md w-full bg-green-50 rounded-lg shadow-lg p-8">
                <div class="flex justify-center mb-6">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('img/favicon.ico') }}" class="h-24 w-auto" alt="">
                    </a>
                </div>

                <div class="text-center mb-8">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('img/logo-cima.png') }}" alt="Logo" class="max-w-[200px] mx-auto">
                    </a>
                    <h5 class="text-xl font-bold text-gray-800 mt-4">Audiências Públicas</h5>
                </div>

                <form class="space-y-6" name="formLogin" action="{{ route('login') }}" method="POST">
                    @csrf
                    <div>
                        <label for="login" class="block text-sm font-medium text-gray-700 mb-1">Login</label>
                        <input type="text" name="login" id="login" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600">
                    </div>

                    <div>
                        <label for="senha" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                        <input type="password" name="senha" id="senha" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600">
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150">
                            Entrar
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>

<a href="#" class="fixed bottom-4 right-4 bg-green-700 text-white p-2 rounded-full shadow-md hover:bg-green-800 transition-colors">
    <i class="fas fa-arrow-up"></i>
</a>

{{-- Script simples para fechar alerts --}}
<script>
    // Fechar alertas manualmente (já está no onclick, mas podemos adicionar um listener global se necessário)
</script>
</body>

</html>
