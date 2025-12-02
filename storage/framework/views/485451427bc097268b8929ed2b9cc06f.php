<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Home')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Bienvenida -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    ¡Bienvenido de nuevo, <?php echo e(Auth::user()->name); ?>! 👋
                </h1>
                <p class="text-xl text-gray-600">Gestiona tu tienda de forma eficiente</p>
            </div>

            <!-- Stats Grid - Datos REALES -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <!-- Mis Prendas - SOLO las del usuario -->
                <a href="<?php echo e(route('mis-prendas.index')); ?>" class="group">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500 transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-lg mr-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl">👕</span>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-gray-900">
                                    <?php
                                        $misProductos = \App\Models\Producto::where('usuario_id', auth()->id())->count();
                                        echo $misProductos;
                                    ?>
                                </h3>
                                <p class="text-gray-600">Mis Prendas</p>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Total Pedidos - TODOS los pedidos -->
                <a href="<?php echo e(route('mis-pedidos.index')); ?>" class="group">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500 transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-lg mr-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl">📦</span>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-gray-900">
                                    <?php
                                        // TODOS los pedidos realizados
                                        $totalPedidos = \App\Models\Pedido::count();
                                        echo $totalPedidos;
                                    ?>
                                </h3>
                                <p class="text-gray-600">Total Pedidos</p>
                                <p class="text-green-600 text-sm font-medium">
                                    <?php
                                        $hoy = \Carbon\Carbon::today();
                                        $manana = \Carbon\Carbon::tomorrow();
                                        $pedidosHoy = \App\Models\Pedido::where('fecha_pedido', '>=', $hoy)
                                            ->where('fecha_pedido', '<', $manana)
                                            ->count();
                                        echo $pedidosHoy . ' hoy';
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Mis Favoritos -->
                <a href="<?php echo e(route('favoritos.index')); ?>" class="group">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500 transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-lg mr-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl">❤️</span>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-gray-900">
                                    <?php echo e(Auth::user()->favoritos->count()); ?>

                                </h3>
                                <p class="text-gray-600">Mis Favoritos</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Quick Actions -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Acciones Rápidas</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Profile -->
                    <a href="<?php echo e(route('profile.edit')); ?>" class="group">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl text-white">👤</span>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Mi Perfil</h4>
                            <p class="text-gray-600 text-sm">Editar información personal</p>
                        </div>
                    </a>

                    <!-- Colección -->
                    <a href="<?php echo e(route('coleccion')); ?>" class="group">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl text-white">🛍️</span>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Ver Colección</h4>
                            <p class="text-gray-600 text-sm">Explorar productos</p>
                        </div>
                    </a>

                    <!-- Soporte -->
                    <a href="<?php echo e(route('soporte.index')); ?>" class="group">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl text-white">💬</span>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Soporte</h4>
                            <p class="text-gray-600 text-sm">Ayuda y contacto</p>
                        </div>
                    </a>

                    <!-- Panel de Administrador - SOLO para admins -->
                    <?php if(Auth::user()->rol === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="group">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl text-white">⚙️</span>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Panel de Administrador</h4>
                            <p class="text-gray-600 text-sm">Gestión completa del sistema</p>
                        </div>
                    </a>
                    <?php else: ?>
                    <!-- Alternativa para usuarios normales -->
                    <a href="<?php echo e(route('carrito.get')); ?>" class="group">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center transition-all duration-300 hover:shadow-xl hover:transform hover:-translate-y-2">
                            <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <span class="text-2xl text-white">🛒</span>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Mi Carrito</h4>
                            <p class="text-gray-600 text-sm">Ver carrito de compras</p>
                        </div>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Historial de Pedidos - TODOS los pedidos -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        Historial de Pedidos - <?php echo e(\Carbon\Carbon::now()->isoFormat('DD MMMM YYYY')); ?>

                    </h2>
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('mis-pedidos.index')); ?>" class="text-blue-600 hover:text-blue-800 font-medium">Ver todos</a>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <?php
                        // Obtener TODOS los pedidos recientes
                        $pedidosRecientes = \App\Models\Pedido::latest()
                            ->take(5)
                            ->get();
                    ?>

                    <!-- Resumen -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-800 font-semibold">Resumen General</p>
                                <p class="text-blue-600 text-sm">
                                    <?php echo e($pedidosRecientes->count()); ?> pedidos recientes
                                </p>
                            </div>
                            <div class="text-blue-800 font-bold">
                                Total: <?php echo e(\App\Models\Pedido::count()); ?> pedidos
                            </div>
                        </div>
                    </div>

                    <?php $__empty_1 = true; $__currentLoopData = $pedidosRecientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pedido): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('mis-pedidos.show', $pedido)); ?>" class="block hover:bg-gray-50 rounded-lg transition-colors border border-gray-200">
                        <div class="flex items-center p-4">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4
                                <?php if($pedido->estado == 'Entregado'): ?> bg-green-100 text-green-600
                                <?php elseif($pedido->estado == 'Procesando'): ?> bg-yellow-100 text-yellow-600
                                <?php elseif($pedido->estado == 'Enviado'): ?> bg-blue-100 text-blue-600
                                <?php else: ?> bg-gray-100 text-gray-600 <?php endif; ?>">
                                <span class="text-xl">
                                    <?php if($pedido->estado == 'Entregado'): ?> ✅
                                    <?php elseif($pedido->estado == 'Procesando'): ?> ⏳
                                    <?php elseif($pedido->estado == 'Enviado'): ?> 🚚
                                    <?php else: ?> 📦 <?php endif; ?>
                                </span>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">Pedido #<?php echo e($pedido->id); ?></p>
                                <p class="text-gray-600 text-sm">
                                    <?php if($pedido->fecha_pedido): ?>
                                        <?php echo e(\Carbon\Carbon::parse($pedido->fecha_pedido)->format('H:i')); ?> • 
                                        €<?php echo e(number_format($pedido->total, 2)); ?>

                                    <?php else: ?>
                                        Reciente • €<?php echo e(number_format($pedido->total, 2)); ?>

                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                <?php if($pedido->estado == 'Entregado'): ?> bg-green-100 text-green-800
                                <?php elseif($pedido->estado == 'Procesando'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($pedido->estado == 'Enviado'): ?> bg-blue-100 text-blue-800
                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                <?php echo e($pedido->estado ?? 'Pendiente'); ?>

                            </span>
                        </div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl">📦</span>
                        </div>
                        <p class="text-gray-500 mb-2">No hay pedidos</p>
                        <a href="<?php echo e(route('coleccion')); ?>" class="text-blue-600 hover:text-blue-800 font-medium">
                            Realizar un pedido
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<!-- Cambio de estilos por Joha -->
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>