<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Esportes e Lazer</title>
    <meta name="description" content="Plataforma completa para gestão de secretarias de esportes e lazer. Gerencie múltiplas modalidades, professores, alunos e atividades em um só lugar.">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .hero-pattern {
            background-color: #667eea;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .scroll-smooth {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="scroll-smooth">
    <!-- Header/Navbar -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-running text-3xl text-indigo-600 mr-3"></i>
                    <span class="text-xl font-bold text-gray-800">Sistema de Esportes</span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#funcionalidades" class="text-gray-700 hover:text-indigo-600 transition">Funcionalidades</a>
                    <a href="#beneficios" class="text-gray-700 hover:text-indigo-600 transition">Benefícios</a>
                    <a href="#planos" class="text-gray-700 hover:text-indigo-600 transition">Planos</a>
                    <a href="#contato" class="text-gray-700 hover:text-indigo-600 transition">Contato</a>
                    <a href="app/login.php" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Acessar Sistema
                    </a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-indigo-600">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="#funcionalidades" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded">Funcionalidades</a>
                <a href="#beneficios" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded">Benefícios</a>
                <a href="#planos" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded">Planos</a>
                <a href="#contato" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded">Contato</a>
                <a href="app/login.php" class="block px-3 py-2 bg-indigo-600 text-white rounded">Acessar Sistema</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-pattern pt-24 pb-20 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Gestão Completa para Secretarias de Esportes e Lazer
                    </h1>
                    <p class="text-xl mb-8 text-indigo-100">
                        Plataforma moderna e intuitiva para gerenciar múltiplas modalidades esportivas, professores, alunos e atividades em um único sistema.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#contato" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-indigo-50 transition text-center">
                            Solicitar Demonstração
                        </a>
                        <a href="#funcionalidades" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-indigo-600 transition text-center">
                            Conhecer Funcionalidades
                        </a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-2xl p-8 border border-white border-opacity-20">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="text-center">
                                <i class="fas fa-users text-5xl mb-3"></i>
                                <p class="text-2xl font-bold">Alunos</p>
                                <p class="text-indigo-200">Gestão completa</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-chalkboard-teacher text-5xl mb-3"></i>
                                <p class="text-2xl font-bold">Professores</p>
                                <p class="text-indigo-200">Controle total</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-calendar-alt text-5xl mb-3"></i>
                                <p class="text-2xl font-bold">Eventos</p>
                                <p class="text-indigo-200">Calendário integrado</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-chart-line text-5xl mb-3"></i>
                                <p class="text-2xl font-bold">Relatórios</p>
                                <p class="text-indigo-200">Dashboards visuais</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modalidades Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Múltiplas Modalidades Esportivas</h2>
                <p class="text-xl text-gray-600">Gerencie diferentes esportes em uma única plataforma</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                    <i class="fas fa-running text-4xl text-indigo-600 mb-3"></i>
                    <p class="font-semibold text-gray-800">Corrida</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                    <i class="fas fa-walking text-4xl text-green-600 mb-3"></i>
                    <p class="font-semibold text-gray-800">Caminhada</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                    <i class="fas fa-music text-4xl text-pink-600 mb-3"></i>
                    <p class="font-semibold text-gray-800">Dança</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                    <i class="fas fa-hand-rock text-4xl text-orange-600 mb-3"></i>
                    <p class="font-semibold text-gray-800">Capoeira</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                    <i class="fas fa-fist-raised text-4xl text-red-600 mb-3"></i>
                    <p class="font-semibold text-gray-800">Karatê</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition">
                    <i class="fas fa-plus-circle text-4xl text-gray-600 mb-3"></i>
                    <p class="font-semibold text-gray-800">E mais...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Funcionalidades Section -->
    <section id="funcionalidades" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Funcionalidades Completas</h2>
                <p class="text-xl text-gray-600">Tudo que você precisa para gerenciar sua secretaria de esportes</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-users text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Gestão de Alunos</h3>
                    <p class="text-gray-600">Cadastro completo de alunos com anamnese, histórico de atividades e acompanhamento de evolução.</p>
                </div>
                <!-- Feature 2 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chalkboard-teacher text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Gestão de Professores</h3>
                    <p class="text-gray-600">Controle de professores por modalidade, com acesso personalizado e ferramentas de gestão.</p>
                </div>
                <!-- Feature 3 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-dumbbell text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Planos de Atividades</h3>
                    <p class="text-gray-600">Criação de planos personalizados com atividades diárias, controle de conclusão e feedback.</p>
                </div>
                <!-- Feature 4 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-users-cog text-2xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Grupos e Turmas</h3>
                    <p class="text-gray-600">Organize alunos em grupos por modalidade, nível ou horário para melhor gestão.</p>
                </div>
                <!-- Feature 5 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-calendar-check text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Eventos e Calendário</h3>
                    <p class="text-gray-600">Cadastro de eventos com visibilidade configurável (geral ou por grupo) e calendário integrado.</p>
                </div>
                <!-- Feature 6 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chart-bar text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Dashboards e Relatórios</h3>
                    <p class="text-gray-600">Visualize métricas importantes com gráficos interativos e relatórios detalhados para tomada de decisão.</p>
                </div>
                <!-- Feature 7 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-pink-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-mobile-alt text-2xl text-pink-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">App PWA para Alunos</h3>
                    <p class="text-gray-600">Aplicativo instalável no celular com acesso offline, notificações e interface otimizada.</p>
                </div>
                <!-- Feature 8 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-teal-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-palette text-2xl text-teal-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Personalização Total</h3>
                    <p class="text-gray-600">Customize logo, cores e identidade visual para refletir a marca da sua secretaria.</p>
                </div>
                <!-- Feature 9 -->
                <div class="feature-card bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-2xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Multi-tenant Seguro</h3>
                    <p class="text-gray-600">Gerencie múltiplas secretarias com isolamento total de dados e segurança garantida.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefícios Section -->
    <section id="beneficios" class="py-20 bg-gradient-to-br from-indigo-50 to-purple-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Por Que Escolher Nosso Sistema?</h2>
                <p class="text-xl text-gray-600">Benefícios que fazem a diferença na gestão esportiva</p>
            </div>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Economia de Tempo</h3>
                        <p class="text-gray-600">Automatize processos e reduza o trabalho manual, permitindo que sua equipe foque no que realmente importa.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Dados Centralizados</h3>
                        <p class="text-gray-600">Todas as informações em um só lugar, acessíveis de qualquer dispositivo, a qualquer momento.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Tomada de Decisão Inteligente</h3>
                        <p class="text-gray-600">Dashboards visuais e relatórios detalhados para decisões baseadas em dados reais.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Engajamento dos Alunos</h3>
                        <p class="text-gray-600">App mobile intuitivo que mantém os alunos conectados e motivados com suas atividades.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Escalabilidade</h3>
                        <p class="text-gray-600">Comece pequeno e cresça sem limites. O sistema acompanha o crescimento da sua secretaria.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Suporte Dedicado</h3>
                        <p class="text-gray-600">Equipe pronta para ajudar na implementação e uso contínuo do sistema.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Planos Section -->
    <section id="planos" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Planos Flexíveis</h2>
                <p class="text-xl text-gray-600">Escolha o plano ideal para sua secretaria</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Plano Básico -->
                <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 hover:border-indigo-600 transition">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Básico</h3>
                    <p class="text-gray-600 mb-6">Para secretarias iniciantes</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-gray-800">R$ 299</span>
                        <span class="text-gray-600">/mês</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Até 3 modalidades
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Até 5 professores
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Até 200 alunos
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Relatórios básicos
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            App PWA para alunos
                        </li>
                    </ul>
                    <a href="#contato" class="block w-full bg-gray-200 text-gray-800 text-center py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                        Contratar
                    </a>
                </div>
                <!-- Plano Profissional -->
                <div class="bg-indigo-600 text-white rounded-2xl p-8 transform scale-105 shadow-2xl">
                    <div class="bg-yellow-400 text-indigo-900 text-xs font-bold px-3 py-1 rounded-full inline-block mb-4">
                        MAIS POPULAR
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Profissional</h3>
                    <p class="text-indigo-100 mb-6">Para secretarias em crescimento</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold">R$ 599</span>
                        <span class="text-indigo-100">/mês</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            Modalidades ilimitadas
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            Até 15 professores
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            Até 500 alunos
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            Dashboards completos
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            Personalização total
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-yellow-400 mr-3"></i>
                            Suporte prioritário
                        </li>
                    </ul>
                    <a href="#contato" class="block w-full bg-white text-indigo-600 text-center py-3 rounded-lg font-semibold hover:bg-indigo-50 transition">
                        Contratar
                    </a>
                </div>
                <!-- Plano Enterprise -->
                <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 hover:border-indigo-600 transition">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Enterprise</h3>
                    <p class="text-gray-600 mb-6">Para grandes secretarias</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-gray-800">Custom</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Tudo do Profissional
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Professores ilimitados
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Alunos ilimitados
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Multi-tenant
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Integrações customizadas
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            Suporte 24/7
                        </li>
                    </ul>
                    <a href="#contato" class="block w-full bg-gray-200 text-gray-800 text-center py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                        Fale Conosco
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contato Section -->
    <section id="contato" class="py-20 bg-gradient-to-br from-indigo-600 to-purple-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Entre em Contato</h2>
                <p class="text-xl text-indigo-100">Solicite uma demonstração ou tire suas dúvidas</p>
            </div>
            <div class="bg-white rounded-2xl p-8 text-gray-800">
                <form id="contact-form" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold mb-2">Nome Completo</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold mb-2">E-mail</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-semibold mb-2">Telefone</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-semibold mb-2">Cidade/Estado</label>
                            <input type="text" id="city" name="city" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label for="organization" class="block text-sm font-semibold mb-2">Secretaria/Organização</label>
                        <input type="text" id="organization" name="organization" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-semibold mb-2">Mensagem</label>
                        <textarea id="message" name="message" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-lg font-semibold hover:bg-indigo-700 transition text-lg">
                        Enviar Mensagem
                    </button>
                </form>
                <div id="form-message" class="hidden mt-4 p-4 rounded-lg"></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-running text-2xl text-indigo-400 mr-2"></i>
                        <span class="text-lg font-bold">Sistema de Esportes</span>
                    </div>
                    <p class="text-gray-400">Plataforma completa para gestão de secretarias de esportes e lazer.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Links Rápidos</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#funcionalidades" class="hover:text-white transition">Funcionalidades</a></li>
                        <li><a href="#beneficios" class="hover:text-white transition">Benefícios</a></li>
                        <li><a href="#planos" class="hover:text-white transition">Planos</a></li>
                        <li><a href="#contato" class="hover:text-white transition">Contato</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Suporte</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Documentação</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Tutoriais</a></li>
                        <li><a href="app/login.php" class="hover:text-white transition">Acessar Sistema</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contato</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> contato@sistema.com</li>
                        <li><i class="fas fa-phone mr-2"></i> (00) 0000-0000</li>
                        <li class="pt-4 flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook text-xl"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram text-xl"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-linkedin text-xl"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Sistema de Gestão de Esportes. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });

        // Contact form
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const messageDiv = document.getElementById('form-message');
            messageDiv.className = 'mt-4 p-4 rounded-lg bg-green-100 text-green-800';
            messageDiv.textContent = 'Mensagem enviada com sucesso! Entraremos em contato em breve.';
            messageDiv.classList.remove('hidden');
            this.reset();
            setTimeout(() => {
                messageDiv.classList.add('hidden');
            }, 5000);
        });
    </script>
</body>
</html>
