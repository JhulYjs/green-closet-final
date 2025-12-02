<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - GreenCloset</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        'sans': ['Figtree', 'Inter', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'] 
                    },
                    colors: { 
                        'brand': { 
                            '50': '#f4f6f3', '100': '#e5e9e2', '200': '#cbd3c7', '300': '#94a68e',
                            '400': '#7c9176', '500': '#5c7356', '600': '#455a41', '700': '#374834',
                            '800': '#2d3a2b', '900': '#253024', '950': '#141a14' 
                        } 
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-brand-50" x-data="{ openSidebar: false }">
<div class="flex h-screen">

    <!-- Sidebar -->
    <div 
        class="bg-brand-800 text-brand-100 w-64 flex flex-col shadow-lg
               fixed inset-y-0 left-0 z-40 transform transition-transform duration-300
               -translate-x-full lg:translate-x-0 lg:relative lg:flex"
        :class="{ 'translate-x-0': openSidebar }"
    >
        <div class="p-6 text-center border-b border-brand-700">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-2xl font-serif font-bold text-white">Admin</a>
            <p class="text-xs text-brand-300">GreenCloset</p>
        </div>

        <nav class="flex-grow p-4 space-y-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" 
               class="flex items-center px-4 py-2 rounded-lg font-semibold transition-colors duration-200 
                      <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-brand-900 text-white' : 'text-brand-200 hover:bg-brand-700 hover:text-white'); ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <a href="<?php echo e(route('admin.usuarios.index')); ?>" 
               class="flex items-center px-4 py-2 rounded-lg transition-colors duration-200 
                      <?php echo e(request()->routeIs('admin.usuarios.*') ? 'bg-brand-900 text-white font-semibold' : 'text-brand-200 hover:bg-brand-700 hover:text-white'); ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                Usuarios
            </a>

            <a href="<?php echo e(route('admin.productos.index')); ?>"
               class="flex items-center px-4 py-2 rounded-lg transition-colors duration-200 
                      <?php echo e(request()->routeIs('admin.productos.*') ? 'bg-brand-900 text-white font-semibold' : 'text-brand-200 hover:bg-brand-700 hover:text-white'); ?>">
               <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
               </svg>
                Productos
            </a>

            <a href="<?php echo e(route('admin.categorias.index')); ?>"
               class="flex items-center px-4 py-2 rounded-lg transition-colors duration-200 <?php echo e(request()->routeIs('admin.categorias.*') ? 'bg-brand-900 text-white font-semibold' : 'text-brand-200 hover:bg-brand-700 hover:text-white'); ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Categorías
            </a>

            <a href="<?php echo e(route('admin.pedidos.index')); ?>"
               class="flex items-center px-4 py-2 rounded-lg transition-colors duration-200 
                      <?php echo e(request()->routeIs('admin.pedidos.*') ? 'bg-brand-900 text-white font-semibold' : 'text-brand-200 hover:bg-brand-700 hover:text-white'); ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Pedidos
            </a>

            <a href="<?php echo e(route('admin.soporte.index')); ?>"
               class="flex items-center px-4 py-2 rounded-lg transition-colors duration-200
                      <?php echo e(request()->routeIs('admin.soporte.*') ? 'bg-brand-900 text-white font-semibold' : 'text-brand-200 hover:bg-brand-700 hover:text-white'); ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Mensajes Soporte
            </a>

            <a href="<?php echo e(route('admin.productos.pendientes')); ?>" 
               class="flex items-center px-4 py-2 text-white-700 hover:bg-brand-700 rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Pendientes de Aprobación
                <?php
                    $pendientesCount = App\Models\Producto::where('estado_aprobacion', 'pendiente')->count();
                ?>
                <?php if($pendientesCount > 0): ?>
                    <span class="ml-auto bg-amber-500 text-white text-xs px-2 py-1 rounded-full">
                        <?php echo e($pendientesCount); ?>

                    </span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="p-4 border-t border-brand-700 space-y-2">
            <a href="<?php echo e(route('home')); ?>" target="_blank"
               class="flex items-center w-full px-4 py-2 rounded-lg text-brand-200 hover:bg-brand-700 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Ver Tienda
            </a>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="flex items-center w-full px-4 py-2 rounded-lg text-brand-200 hover:bg-red-800 hover:text-white transition-colors duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

    <!-- Overlay móvil -->
    <div
        class="fixed inset-0 bg-black bg-opacity-40 z-30 lg:hidden"
        x-show="openSidebar"
        @click="openSidebar=false"
        x-transition.opacity
    ></div>

    <!-- Área Principal -->
    <div class="flex-1 flex flex-col lg:ml-0 overflow-hidden">
        <header class="bg-white border-b border-brand-200 shadow-sm">
            <div class="px-6 py-4 flex justify-between items-center">
                <button class="lg:hidden mr-3" @click="openSidebar = true">
                    <svg class="w-7 h-7 text-brand-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-xl font-semibold text-brand-800"><?php echo e($header ?? $title ?? 'Admin Panel'); ?></h1>
                <span class="text-sm text-brand-600">Hola, <?php echo e(Auth::user()->nombre_completo ?? 'Admin'); ?></span>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-brand-50 p-6">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
</body>
</html>
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/layouts/admin.blade.php ENDPATH**/ ?>