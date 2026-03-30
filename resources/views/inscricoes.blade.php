@extends('layouts.app')

@section('title', 'Avança Caruaru - Ouvidoria Digital - Participe')

@section('content')
    <div class="container mx-auto px-4 py-8 flex-1">
        <div class="max-w-4xl mx-auto">

            {{-- Mensagens flash de sucesso/erro --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm" role="alert">
                    <p class="font-bold">Sucesso!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm" role="alert">
                    <p class="font-bold">Erro!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            {{-- Erros de validação --}}
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm" role="alert">
                    <p class="font-bold mb-2">Por favor, corrija os seguintes erros:</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-lg p-6 md:p-8">
                <!-- Stepper -->
                <div class="flex justify-center items-center mb-8">
                    <div class="step-indicator step-active" data-step="1">1</div>
                    <div class="step-line line-inactive"></div>
                    <div class="step-indicator step-inactive" data-step="2">2</div>
                    <div class="step-line line-inactive"></div>
                    <div class="step-indicator step-inactive" data-step="3">3</div>
                    <div class="step-line line-inactive"></div>
                    <div class="step-indicator step-inactive" data-step="4">4</div>
                </div>

                <form action="{{ route('inscricoes.store') }}" method="POST" id="multiStepForm">
                    @csrf

                    <!-- Parte 1: Dados Pessoais -->
                    <div class="form-step" data-step="1">
                        <h3 class="text-xl font-semibold text-[#285d35] border-b-2 border-[#285d35] pb-2 mb-6">
                            <i class="fas fa-user-circle me-2"></i>Dados Pessoais
                        </h3>
                        <div class="space-y-4">
                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="nome" class="block text-sm font-medium text-gray-700 mb-1 required-field">Nome Completo</label>
                                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('nome') is-invalid @enderror" id="nome" name="nome" value="{{ old('nome') }}" required>
                                    <div class="invalid-feedback">Por favor, informe seu nome completo</div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600" id="cpf" name="cpf" maxlength="14" value="{{ old('cpf') }}">
                                    <div id="cpf-error" class="cpf-error-message hidden">CPF inválido</div>
                                </div>
                            </div>

                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                                    <input type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                                    <div class="invalid-feedback">Por favor, informe um e-mail válido</div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="telefone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                                    <input type="tel" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600" id="telefone" name="telefone" maxlength="15" value="{{ old('telefone') }}">
                                    <div class="invalid-feedback">Por favor, informe um telefone válido (com DDD)</div>
                                </div>
                            </div>

                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="genero" class="block text-sm font-medium text-gray-700 mb-1 required-field">Gênero</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('genero') is-invalid @enderror" name="genero" id="genero" required>
                                        <option value="" selected disabled>Selecione uma opção</option>
                                        <option value="Masculino" {{ old('genero') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                        <option value="Feminino" {{ old('genero') == 'Feminino' ? 'selected' : '' }}>Feminino</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor, selecione seu gênero</div>
                                </div>
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="idade" class="block text-sm font-medium text-gray-700 mb-1 required-field">Idade</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('idade') is-invalid @enderror" name="idade" id="idade" required>
                                        <option value="" selected disabled>Selecione sua faixa etária</option>
                                        @foreach($idades as $idade)
                                            <option value="{{ $idade->id }}" {{ old('idade') == $idade->id ? 'selected' : '' }}>{{ $idade->idade }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Por favor, selecione sua faixa etária</div>
                                </div>
                            </div>

                            <div class="flex flex-wrap -mx-2">
                                <div class="w-full md:w-1/2 px-2 mb-4">
                                    <label for="zona" class="block text-sm font-medium text-gray-700 mb-1 required-field">Zona</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('zona') is-invalid @enderror" name="zona" id="zona" required>
                                        <option value="" selected disabled>Selecione sua zona</option>
                                        <option value="Zona Rural" {{ old('zona') == 'Zona Rural' ? 'selected' : '' }}>Zona Rural</option>
                                        <option value="Zona Urbana" {{ old('zona') == 'Zona Urbana' ? 'selected' : '' }}>Zona Urbana</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor, selecione sua zona</div>
                                </div>

                                <div class="w-full md:w-1/2 px-2 mb-4" id="bairro_urbano_container">
                                    <label for="bairro" class="block text-sm font-medium text-gray-700 mb-1 required-field">Bairro</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('bairro') is-invalid @enderror" name="bairro" id="bairro">
                                        <option value="" selected disabled>Selecione um bairro</option>
                                        @foreach($bairros as $bairro)
                                            <option value="{{ $bairro->id }}" {{ old('bairro') == $bairro->id ? 'selected' : '' }}>{{ $bairro->nome }}</option>
                                        @endforeach
                                        <option value="Outro" {{ old('bairro') == 'Outro' ? 'selected' : '' }}>Outro</option>
                                    </select>
                                    <div class="invalid-feedback">Por favor, selecione seu bairro</div>
                                </div>

                                <div class="w-full md:w-1/2 px-2 mb-4 hidden" id="bairro_rural_container">
                                    <label for="bairro_rural" class="block text-sm font-medium text-gray-700 mb-1 required-field">Sítio/Distrito</label>
                                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 @error('bairro_rural') is-invalid @enderror" id="bairro_rural" name="bairro_rural" value="{{ old('bairro_rural') }}">
                                    <div class="invalid-feedback">Por favor, informe o nome do sítio ou distrito</div>
                                </div>
                            </div>

                            {{-- LGPD Consent Checkbox --}}
                            <div>
                                <input type="checkbox" name="lgpd_consent" id="lgpd_consent" required>
                                <div class="invalid-feedback">É necessário confirmar que está de acordo com a coleta dos dados.</div>
                                <label for="lgpd_consent" class="pl-3 text-justify">
                                    Declaro estar ciente de que meus dados pessoais serão coletados e tratados exclusivamente para fins de consultas públicas e coleta de informações em áreas de interesse, em conformidade com a Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018). As informações serão utilizadas apenas para embasar políticas públicas e direcionar novos investimentos visando a melhoria da cidade, com garantia de sigilo e segurança. *
                                </label>
                            </div>
                        </div>
                        <div class="flex justify-center mt-6">
                            <button type="button" class="bg-[#2e6b3b] hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full transition next-step">Avançar</button>
                        </div>
                    </div>

                    <!-- Parte 2: Temas de Interesse -->
                    <div class="form-step hidden" data-step="2">
                        <h3 class="text-xl font-semibold text-[#285d35] border-b-2 border-[#285d35] pb-2 mb-6">
                            <i class="fas fa-list me-2"></i>Sobre qual tema você deseja discutir e registrar suas prioridades?
                        </h3>
                        <div class="space-y-4">
                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500" id="selecionar_todos">
                                <label class="ml-2 text-gray-700" for="selecionar_todos"><strong>Selecionar todos os temas</strong></label>
                            </div>
                            @foreach($temas as $tema)
                                <div class="tema-item">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input tema-checkbox w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
                                               name="temas[]"
                                               id="tema_{{ $tema->id }}"
                                               value="{{ $tema->id }}"
                                               data-tema-id="{{ $tema->id }}"
                                            {{ is_array(old('temas')) && in_array($tema->id, old('temas')) ? 'checked' : '' }}>
                                        <label class="ml-2 text-gray-700" for="tema_{{ $tema->id }}">
                                            <strong>{{ $tema->nome }}</strong>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-center gap-4 mt-6">
                            <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-full transition prev-step">Voltar</button>
                            <button type="button" class="bg-[#2e6b3b] hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full transition next-step">Avançar</button>
                        </div>
                    </div>

                    <!-- Parte 3: Tópicos dos Temas Selecionados -->
                    <div class="form-step hidden" data-step="3">
                        <h3 class="text-xl font-semibold text-[#285d35] border-b-2 border-[#285d35] pb-2 mb-6">
                            <i class="fas fa-check-circle me-2"></i>Selecione as prioridades para os temas escolhidos
                        </h3>
                        <div id="topicos-container" class="space-y-4">
                            <!-- Os tópicos serão gerados dinamicamente via JavaScript -->
                        </div>
                        <div class="flex justify-center gap-4 mt-6">
                            <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-full transition prev-step">Voltar</button>
                            <button type="button" class="bg-[#2e6b3b] hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full transition next-step">Avançar</button>
                        </div>
                    </div>

                    <!-- Parte 4: Comentários Finais e Envio -->
                    <div class="form-step hidden" data-step="4">
                        <h3 class="text-xl font-semibold text-[#285d35] border-b-2 border-[#285d35] pb-2 mb-6">
                            <i><img src="{{ asset('img/Vector.png') }}" style="width: 28px;" alt="" class="inline mr-2"></i>Participe da transformação, suas sugestões moldam o futuro!
                        </h3>
                        <div class="mb-4">
                            <label for="observacao" class="block text-sm font-medium text-gray-700 mb-2">Contribua com ideias, sugestões ou comentários sobre como Caruaru pode continuar avançando:</label>
                            <textarea rows="3" name="observacao" id="observacao" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600" placeholder="Sua resposta">{{ old('observacao') }}</textarea>
                        </div>
                        <div class="flex justify-center gap-4 mt-6">
                            <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-full transition prev-step">Voltar</button>
                            <button type="submit" class="bg-[#2e6b3b] hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full transition"><i class="fas fa-paper-plane me-2"></i>Finalizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Custom styles that cannot be replaced by Tailwind utilities */
        .step-indicator {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #4B5563;
            position: relative;
            z-index: 2;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        .step-active {
            background-color: #064E3B;
        }
        .step-inactive {
            background-color: #6B7280;
        }
        .step-line {
            height: 2px;
            background-color: #4B5563;
            flex: 1;
            margin: 0 8px;
            position: relative;
            z-index: 1;
        }
        .line-active {
            background-color: #064E3B;
        }
        .line-inactive {
            background-color: #6B7280;
        }
        .topicos-tema {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .invalid-topic {
            border: 1px solid #dc3545 !important;
            padding: 10px;
            border-radius: 5px;
            animation: shake 0.5s;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }
        .is-invalid {
            border-color: #dc3545 !important;
            background-color: #fff5f5;
        }
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
        .cpf-error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
        .hidden {
            display: none;
        }
        .form-step {
            transition: all 0.3s ease;
        }
    </style>

    @push('scripts')
        <script>
            // Dados completos dos temas (com tópicos) passados do backend
            const temasData = @json($temas);

            document.addEventListener("DOMContentLoaded", function() {
                const steps = document.querySelectorAll(".form-step");
                let currentStep = 0;

                function updateStepper(currentStepIndex) {
                    const indicators = document.querySelectorAll('.step-indicator');
                    const lines = document.querySelectorAll('.step-line');

                    indicators.forEach((indicator, index) => {
                        if (index < currentStepIndex) {
                            indicator.classList.add('step-active');
                            indicator.classList.remove('step-inactive');
                        } else if (index === currentStepIndex) {
                            indicator.classList.add('step-active');
                            indicator.classList.remove('step-inactive');
                        } else {
                            indicator.classList.remove('step-active');
                            indicator.classList.add('step-inactive');
                        }
                    });

                    lines.forEach((line, index) => {
                        if (index < currentStepIndex) {
                            line.classList.add('line-active');
                            line.classList.remove('line-inactive');
                        } else {
                            line.classList.remove('line-active');
                            line.classList.add('line-inactive');
                        }
                    });
                }

                function showStep(index) {
                    steps.forEach((step, i) => {
                        step.classList.toggle("hidden", i !== index);
                    });
                }

                function validarTopicos() {
                    const temasComTopicos = document.querySelectorAll('.topicos-tema');
                    let isValid = true;

                    temasComTopicos.forEach(tema => {
                        const checkedCount = tema.querySelectorAll('.topico-checkbox:checked').length;
                        if (checkedCount === 0) {
                            isValid = false;
                            tema.classList.add('invalid-topic');
                        } else {
                            tema.classList.remove('invalid-topic');
                        }
                    });
                    return isValid;
                }

                function gerarTopicos(idsTemasSelecionados) {
                    const container = document.getElementById('topicos-container');
                    container.innerHTML = '';

                    if (idsTemasSelecionados.length === 0) {
                        container.innerHTML = '<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">Nenhum tema foi selecionado. Por favor, volte e selecione pelo menos um tema.</div>';
                        return false;
                    }

                    // Filtra os temas selecionados a partir dos dados completos
                    const temasSelecionados = temasData.filter(tema => idsTemasSelecionados.includes(tema.id));

                    temasSelecionados.forEach(tema => {
                        if (!tema.topicos || tema.topicos.length === 0) {
                            container.innerHTML += `
                        <div class="mb-4">
                            <h4 class="font-bold mb-3">${tema.nome}</h4>
                            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">Este tema não possui tópicos específicos.</div>
                        </div>
                    `;
                            return;
                        }

                        const topicosHtml = tema.topicos.map(topico => `
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input topico-checkbox w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500"
                            name="topicos[]"
                            data-tema="${tema.id}"
                            id="topico_${tema.id}_${topico.id}"
                            value="${topico.id}">
                        <label class="ml-2 text-gray-700" for="topico_${tema.id}_${topico.id}">
                            ${topico.topico}
                        </label>
                    </div>
                `).join('');

                        container.innerHTML += `
                    <div class="mb-4">
                        <h4 class="font-bold mb-3">${tema.nome}</h4>
                        <div class="topicos-tema">
                            <p class="mb-2 font-bold"><strong>Sobre ${tema.nome}, o que deve ser prioridade?</strong><span class="text-red-500">*</span></p>
                            <p class="text-secondary text-sm">(Escolha até 02 opções)</p>
                            ${topicosHtml}
                        </div>
                    </div>
                `;
                    });

                    configurarLimitesSelecao();
                    return true;
                }

                function configurarLimitesSelecao() {
                    document.querySelectorAll('.topicos-tema').forEach(container => {
                        const checkboxes = container.querySelectorAll('.topico-checkbox');
                        checkboxes.forEach(checkbox => {
                            checkbox.addEventListener('change', function() {
                                const temaId = this.dataset.tema;
                                const checkedCount = Array.from(document.querySelectorAll(`.topico-checkbox[data-tema="${temaId}"]:checked`)).length;
                                if (checkedCount > 2) {
                                    this.checked = false;
                                    alert('Você só pode selecionar no máximo 2 tópicos por tema.');
                                }
                            });
                        });
                    });
                }

                function validarCPF(cpf) {
                    cpf = cpf.replace(/[^\d]+/g, '');
                    if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;
                    let soma = 0;
                    for (let i = 0; i < 9; i++) {
                        soma += parseInt(cpf.charAt(i)) * (10 - i);
                    }
                    let resto = 11 - (soma % 11);
                    let digitoVerificador1 = resto === 10 || resto === 11 ? 0 : resto;
                    if (digitoVerificador1 !== parseInt(cpf.charAt(9))) return false;
                    soma = 0;
                    for (let i = 0; i < 10; i++) {
                        soma += parseInt(cpf.charAt(i)) * (11 - i);
                    }
                    resto = 11 - (soma % 11);
                    let digitoVerificador2 = resto === 10 || resto === 11 ? 0 : resto;
                    return digitoVerificador2 === parseInt(cpf.charAt(10));
                }

                function formatarTelefone(input) {
                    let valor = input.value.replace(/\D/g, '');
                    valor = valor.substring(0, 11);
                    if (valor.length > 10) {
                        input.value = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                    } else if (valor.length > 6) {
                        input.value = valor.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
                    } else if (valor.length > 2) {
                        input.value = valor.replace(/(\d{2})(\d+)/, '($1) $2');
                    } else if (valor.length > 0) {
                        input.value = valor.replace(/^(\d*)/, '($1');
                    }
                }

                function formataCPF(cpf) {
                    cpf = cpf.replace(/[^\d]/g, "");
                    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, "$1.$2.$3-$4");
                }

                // Event listeners
                document.querySelectorAll(".next-step").forEach(btn => {
                    btn.addEventListener("click", async () => {
                        const currentFormStep = steps[currentStep];
                        let isValid = true;

                        // Validação da Etapa 1
                        if (currentStep === 0) {
                            const requiredInputs = currentFormStep.querySelectorAll("[required]");
                            requiredInputs.forEach(input => {
                                if (!input.value.trim()) {
                                    input.classList.add("is-invalid");
                                    isValid = false;
                                } else {
                                    input.classList.remove("is-invalid");
                                }
                            });

                            const emailInput = document.getElementById('email');
                            if (emailInput.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)) {
                                emailInput.classList.add("is-invalid");
                                isValid = false;
                            } else {
                                emailInput.classList.remove("is-invalid");
                            }

                            const telefoneInput = document.getElementById('telefone');
                            if (telefoneInput.value && telefoneInput.value.replace(/\D/g, '').length < 10) {
                                telefoneInput.classList.add("is-invalid");
                                isValid = false;
                            } else {
                                telefoneInput.classList.remove("is-invalid");
                            }

                            const cpfInput = document.getElementById('cpf');
                            if (cpfInput.value && !validarCPF(cpfInput.value)) {
                                cpfInput.classList.add("is-invalid");
                                document.getElementById('cpf-error').style.display = 'block';
                                isValid = false;
                            } else {
                                cpfInput.classList.remove("is-invalid");
                                document.getElementById('cpf-error').style.display = 'none';
                            }

                            const zonaSelect = document.getElementById('zona');
                            if (zonaSelect.value === 'Zona Rural') {
                                const bairroRuralInput = document.getElementById('bairro_rural');
                                if (!bairroRuralInput.value.trim()) {
                                    bairroRuralInput.classList.add("is-invalid");
                                    isValid = false;
                                } else {
                                    bairroRuralInput.classList.remove("is-invalid");
                                }
                            } else if (zonaSelect.value === 'Zona Urbana') {
                                const bairroSelect = document.getElementById('bairro');
                                if (!bairroSelect.value) {
                                    bairroSelect.classList.add("is-invalid");
                                    isValid = false;
                                } else {
                                    bairroSelect.classList.remove("is-invalid");
                                }
                            }

                            // Validação do checkbox LGPD
                            const lgpdCheckbox = document.getElementById('lgpd_consent');
                            if (!lgpdCheckbox.checked) {
                                lgpdCheckbox.classList.add("is-invalid");
                                isValid = false;
                            } else {
                                lgpdCheckbox.classList.remove("is-invalid");
                            }
                        }
                        // Validação da Etapa 2
                        else if (currentStep === 1) {
                            const temasSelecionados = document.querySelectorAll('.tema-checkbox:checked');
                            if (temasSelecionados.length === 0) {
                                isValid = false;
                                alert('Por favor, selecione pelo menos um tema.');
                            } else {
                                // Gerar os tópicos com base nos temas selecionados
                                const idsTemas = Array.from(temasSelecionados).map(cb => parseInt(cb.value));
                                gerarTopicos(idsTemas);
                            }
                        }
                        // Validação da Etapa 3
                        else if (currentStep === 2) {
                            isValid = validarTopicos();
                            if (!isValid) {
                                alert('Por favor, selecione pelo menos 1 tópico para cada tema escolhido');
                            }
                        }

                        if (isValid && currentStep < steps.length - 1) {
                            currentStep++;
                            showStep(currentStep);
                            updateStepper(currentStep);
                        }
                    });
                });

                document.querySelectorAll(".prev-step").forEach(btn => {
                    btn.addEventListener("click", () => {
                        if (currentStep > 0) {
                            currentStep--;
                            showStep(currentStep);
                            updateStepper(currentStep);
                        }
                    });
                });

                document.getElementById('selecionar_todos')?.addEventListener('change', function() {
                    const isChecked = this.checked;
                    document.querySelectorAll('.tema-checkbox').forEach(checkbox => {
                        checkbox.checked = isChecked;
                    });
                });

                const zonaSelect = document.getElementById('zona');
                const bairroUrbanoContainer = document.getElementById('bairro_urbano_container');
                const bairroRuralContainer = document.getElementById('bairro_rural_container');
                const bairroSelect = document.getElementById('bairro');
                const bairroRuralInput = document.getElementById('bairro_rural');

                if (zonaSelect) {
                    zonaSelect.addEventListener('change', function() {
                        if (this.value === 'Zona Rural') {
                            bairroUrbanoContainer.classList.add('hidden');
                            bairroSelect.removeAttribute('required');
                            bairroRuralContainer.classList.remove('hidden');
                            bairroRuralInput.setAttribute('required', 'required');
                        } else if (this.value === 'Zona Urbana') {
                            bairroUrbanoContainer.classList.remove('hidden');
                            bairroSelect.setAttribute('required', 'required');
                            bairroRuralContainer.classList.add('hidden');
                            bairroRuralInput.removeAttribute('required');
                        } else {
                            bairroUrbanoContainer.classList.add('hidden');
                            bairroRuralContainer.classList.add('hidden');
                            bairroSelect.removeAttribute('required');
                            bairroRuralInput.removeAttribute('required');
                        }
                    });
                    // Trigger initial state
                    zonaSelect.dispatchEvent(new Event('change'));
                }

                const cpfInput = document.getElementById('cpf');
                if (cpfInput) {
                    cpfInput.addEventListener('input', function() {
                        const cpfValue = this.value.replace(/\D/g, '');
                        this.value = formataCPF(cpfValue);
                    });
                }

                const telefoneInput = document.getElementById('telefone');
                if (telefoneInput) {
                    telefoneInput.addEventListener('input', function() {
                        formatarTelefone(this);
                    });
                }

                document.querySelector('form').addEventListener('submit', function(e) {
                    const cpfInput = document.getElementById('cpf');
                    if (cpfInput.value && !validarCPF(cpfInput.value)) {
                        e.preventDefault();
                        cpfInput.classList.add('is-invalid');
                        document.getElementById('cpf-error').style.display = 'block';
                        currentStep = 0;
                        showStep(currentStep);
                        updateStepper(currentStep);
                        cpfInput.focus();
                        return;
                    }

                    const emailInput = document.getElementById('email');
                    if (emailInput.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)) {
                        e.preventDefault();
                        emailInput.classList.add('is-invalid');
                        currentStep = 0;
                        showStep(currentStep);
                        updateStepper(currentStep);
                        emailInput.focus();
                        return;
                    }

                    if (!validarTopicos()) {
                        e.preventDefault();
                        currentStep = 2;
                        showStep(currentStep);
                        updateStepper(currentStep);
                        alert('Por favor, selecione pelo menos 1 tópico para cada tema escolhido');
                    }
                });

                // Inicialização
                showStep(currentStep);
                updateStepper(currentStep);
            });
        </script>
    @endpush
@endsection
