<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Formação - Administrador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(rgba(18, 48, 95, 0.9), rgba(18, 48, 95, 0.85)), 
                        url('https://images.unsplash.com/photo-1502136956156-567d85ad392a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        .container-glass {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(18, 48, 95, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #1d3b72 0%, #26488f 100%);
            box-shadow: 0 4px 15px rgba(29, 59, 114, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            border: none;
        }
        
        .btn-gradient:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(29, 59, 114, 0.4);
            background: linear-gradient(135deg, #26488f 0%, #2d52a6 100%);
        }
        
        .btn-gradient:active {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(29, 59, 114, 0.3);
        }
        
        .btn-gradient::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }
        
        .btn-gradient:hover::after {
            left: 100%;
        }
        
        .btn-pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(29, 59, 114, 0.4);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(29, 59, 114, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(29, 59, 114, 0);
            }
        }
        
        .section-title {
            position: relative;
            padding-left: 1rem;
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: linear-gradient(to bottom, #1d3b72, #2d52a6);
            border-radius: 2px;
        }
        
        .header-wave {
            position: relative;
            overflow: hidden;
        }
        
        .header-wave::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 10px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z' fill='%23ffffff'%3E%3C/path%3E%3C/svg%3E");
            background-size: 1200px 100%;
        }
        
        .water-animation {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: url('https://images.unsplash.com/photo-1502136956156-567d85ad392a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') repeat-x;
            background-size: cover;
            opacity: 0.15;
            z-index: -1;
            animation: waterFlow 60s linear infinite;
        }
        
        @keyframes waterFlow {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        .icon-wrapper {
            transition: transform 0.3s ease;
        }
        
        .btn-gradient:hover .icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }
        
        .logo-container {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>
<body>
    <!-- Elemento de animação da água -->
    <div class="water-animation"></div>
    
    <!-- Layout principal -->
    <div class="min-h-screen py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Cabeçalho -->
            <header class="mb-10">
                <div class="bg-white rounded-2xl shadow-lg p-6 header-wave">
                    <div class="flex flex-col md:flex-row items-center justify-between">
                        <div class="flex items-center mb-4 md:mb-0">
                            <div class="logo-container">
                                <div class="bg-gradient-to-r from-[#12305f] to-[#1d3b72] p-3 rounded-xl shadow-lg mr-4">
                                    <i class="fas fa-ship text-white text-2xl"></i>
                                </div>
                            </div>
                            <div>
                                <h1 class="text-3xl font-extrabold text-[#12305f]">PLATAFORMA DE FORMAÇÃO</h1>
                                <p class="text-gray-600 font-medium">Sistema de Gestão Administrativa</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <p class="font-bold text-[#1d3b72]">Administrador</p>
                                <p class="text-sm text-gray-600">Último acesso: Hoje, 10:30</p>
                            </div>
                            <div class="relative">
                                <div class="w-12 h-12 bg-gradient-to-r from-[#1d3b72] to-[#26488f] rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Título da página -->
            <div class="text-center mb-10">
                <h2 class="font-extrabold text-3xl tracking-wide text-white drop-shadow-lg">
                    MENU DO ADMINISTRADOR
                </h2>
                <p class="text-gray-200 mt-2 text-lg">Gerencie todos os aspectos da plataforma de formação</p>
            </div>
            
            <!-- Conteúdo principal -->
            <div class="container-glass px-6 sm:px-10 py-8 sm:py-10">
                <!-- ADMINISTRADORES -->
                <section class="mb-10 pb-8 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold tracking-wide mb-6 section-title text-[#12305f]">ADMINISTRADORES</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                        <a href="/profile" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3 btn-pulse">
                            <div class="icon-wrapper">
                                <i class="fas fa-user-circle text-lg"></i>
                            </div>
                            <span>O meu perfil</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-user-plus text-lg"></i>
                            </div>
                            <span>Criar administradores</span>
                        </a>
                        
                        <a href="users" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-users text-lg"></i>
                            </div>
                            <span>Ver utilizadores </span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-tasks text-lg"></i>
                            </div>
                            <span>Gerir Operações</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-folder-open text-lg"></i>
                            </div>
                            <span>Gerir Categorias</span>
                        </a>
                    </div>
                </section>

                <!-- COORDENADORES PEDAGÓGICOS -->
                <section class="mb-10 pb-8 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold tracking-wide mb-6 section-title text-[#12305f]">COORDENADORES PEDAGÓGICOS</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-chalkboard-teacher text-lg"></i>
                            </div>
                            <span>Criar Coordenadores</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-briefcase text-lg"></i>
                            </div>
                            <span>Bolsa de Coordenadores</span>
                        </a>
                    </div>
                </section>

                <!-- FORMADORES -->
                <section class="mb-10 pb-8 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold tracking-wide mb-6 section-title text-[#12305f]">FORMADORES</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-file-alt text-lg"></i>
                            </div>
                            <span>Ver Candidaturas</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-user-graduate text-lg"></i>
                            </div>
                            <span>Bolsa de Formadores</span>
                        </a>
                    </div>
                </section>

                <!-- ENTIDADES -->
                <section class="mb-10 pb-8 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold tracking-wide mb-6 section-title text-[#12305f]">ENTIDADES</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-university text-lg"></i>
                            </div>
                            <span>Ver Entidades Formadoras</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-hand-holding-usd text-lg"></i>
                            </div>
                            <span>Ver Entidades Financiadoras</span>
                        </a>
                    </div>
                </section>

                <!-- CURSOS / PERCURSOS -->
                <section class="mb-10 pb-8 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold tracking-wide mb-6 section-title text-[#12305f]">CURSOS/PERCURSOS</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-plus-circle text-lg"></i>
                            </div>
                            <span>Criar Curso/Percursos</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-cogs text-lg"></i>
                            </div>
                            <span>Gerir Cursos/Percursos</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-clone text-lg"></i>
                            </div>
                            <span>listar disciplinas</span>
                        </a>
                        
                        <a href="/disciplinas" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-book text-lg"></i>
                            </div>
                            <span>Criar Disciplinas Modelo</span>
                        </a>
                    </div>
                </section>

                <!-- FORMANDOS -->
                <section class="mb-4">
                    <h3 class="text-xl font-extrabold tracking-wide mb-6 section-title text-[#12305f]">FORMANDOS</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-users text-lg"></i>
                            </div>
                            <span>Ver todos Formandos</span>
                        </a>
                        
                        <a href="#" class="btn-gradient text-white px-6 py-4 rounded-xl font-semibold flex items-center justify-center gap-3">
                            <div class="icon-wrapper">
                                <i class="fas fa-layer-group text-lg"></i>
                            </div>
                            <span>Gerir Turmas</span>
                        </a>
                    </div>
                </section>
                
                <!-- Rodapé da página -->
                <div class="mt-12 pt-6 border-t border-gray-300 text-center text-gray-600">
                    <p class="flex items-center justify-center gap-2">
                        <i class="fas fa-ship text-[#1d3b72]"></i>
                       
                    
                </div>
            </div>
        </div>
    </div>
    
    <!-- Script para interatividade adicional -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Adiciona efeito de clique nos botões
            const buttons = document.querySelectorAll('.btn-gradient');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Cria efeito de onda
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size/2;
                    const y = e.clientY - rect.top - size/2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.7);
                        transform: scale(0);
                        animation: ripple-animation 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        top: ${y}px;
                        left: ${x}px;
                    `;
                    
                    this.appendChild(ripple);
                    
                    // Remove o elemento após a animação
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
            
            // Adiciona estilo CSS para animação de ripple
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple-animation {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
            
            // Rotação sutil nos ícones ao passar o mouse
            const icons = document.querySelectorAll('.icon-wrapper');
            icons.forEach(icon => {
                icon.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1) rotate(5deg)';
                });
                
                icon.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                });
            });
        });
    </script>
</body>
</html>