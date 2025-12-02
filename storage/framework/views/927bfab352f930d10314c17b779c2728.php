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
        <h2 class="font-semibold text-xl leading-tight" style="color: #3E2723;">
            <?php echo e(__('Detalle del Pedido')); ?> #<?php echo e($pedido->id); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" style="background: linear-gradient(135deg, #F5F1E6 0%, #E8DFCA 100%); min-height: 80vh;">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="<?php echo e(route('mis-pedidos.index')); ?>" class="text-sm font-semibold transition-colors duration-200 flex items-center" style="color: #E2725B;">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver a Mis Pedidos
                </a>
            </div>
            
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl">
                <div class="p-8">
                    <p class="text-sm font-semibold uppercase tracking-wider" style="color: #E2725B;">Detalle del Pedido</p>
                    <h1 class="text-3xl md:text-4xl font-bold font-serif mt-1" style="color: #3E2723;">Pedido #<?php echo e($pedido->id); ?></h1>
                    <p class="mt-1 text-sm" style="color: #8A9B68;">Realizado el: <?php echo e($pedido->fecha_pedido->format('d/m/Y H:i')); ?></p>

                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                        
                        <div class="md:col-span-2 space-y-4">
                            <h2 class="text-xl font-semibold mb-4" style="color: #3E2723;">Artículos del Pedido</h2>
                            <?php $__empty_1 = true; $__currentLoopData = $pedido->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="bg-white rounded-xl border shadow-sm p-4 flex items-center space-x-4 transition-all duration-200 hover:shadow-md" style="border-color: #E8DFCA;">
                                    <img src="<?php echo e(asset($item->producto?->imagen_url ?? 'placeholder.jpg')); ?>"
                                         alt="<?php echo e($item->producto?->nombre ?? 'Producto no disponible'); ?>" 
                                         class="w-16 h-20 object-cover rounded-lg border flex-shrink-0">
                                    <div class="flex-grow min-w-0">
                                        <h3 class="text-base font-semibold truncate" style="color: #3E2723;"><?php echo e($item->producto?->nombre ?? 'Producto no disponible'); ?></h3>
                                        <p class="text-sm" style="color: #8A9B68;">Precio: $<?php echo e(number_format($item->precio_unitario, 2)); ?></p>
                                        <p class="text-xs" style="color: #E2725B;">Cantidad: <?php echo e($item->cantidad); ?> | Talla: <?php echo e($item->producto?->talla ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p style="color: #8A9B68;">No se encontraron detalles para este pedido.</p>
                            <?php endif; ?>
                        </div>

                        
                        <div class="md:col-span-1 space-y-6">
                            <div class="p-6 rounded-xl border" style="background-color: #F5F1E6; border-color: #E8DFCA;">
                                <h2 class="text-xl font-semibold mb-4" style="color: #3E2723;">Resumen</h2>
                                <?php
                                    // Calcular subtotal de los items (sin envío)
                                    $subtotal = $pedido->detalles->sum(function($item) {
                                        return $item->precio_unitario * $item->cantidad;
                                    });
                                    // Inferir costo de envío
                                    $costo_envio = max(0, $pedido->total - $subtotal); 
                                ?>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between"><span style="color: #8A9B68;">Subtotal:</span><span class="font-medium" style="color: #3E2723;">$<?php echo e(number_format($subtotal, 2)); ?></span></div>
                                    <div class="flex justify-between"><span style="color: #8A9B68;">Envío:</span><span class="font-medium" style="color: #3E2723;">$<?php echo e(number_format($costo_envio, 2)); ?></span></div>
                                    <div class="flex justify-between font-bold text-base border-t pt-3 mt-2" style="border-color: #E8DFCA; color: #3E2723;"><span>Total Pagado:</span><span style="color: #E2725B;">$<?php echo e(number_format($pedido->total, 2)); ?></span></div>
                                    <div class="flex justify-between items-center mt-3">
                                        <span style="color: #8A9B68;">Estado:</span>
                                        <?php
                                            $estadoClase = match($pedido->estado) {
                                                'Entregado' => 'bg-green-100 text-green-800',
                                                'Enviado' => 'bg-blue-100 text-blue-800',
                                                'Cancelado' => 'bg-red-100 text-red-800',
                                                'Procesando' => 'bg-yellow-100 text-yellow-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                        ?>
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($estadoClase); ?>">
                                            <?php echo e($pedido->estado); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 rounded-xl border" style="background-color: #F5F1E6; border-color: #E8DFCA;">
                                <h2 class="text-xl font-semibold mb-4" style="color: #3E2723;">Dirección de Envío</h2>
                                <div class="text-sm space-y-1 whitespace-pre-line" style="color: #8A9B68;">
                                    <?php echo e($pedido->direccion_envio); ?>

                                </div>
                            </div>
                            
                            <div class="mt-6 text-right">
                                <a href="<?php echo e(route('soporte.index', ['asunto' => 'Reclamo Pedido #' . $pedido->id])); ?>" 
                                   class="inline-flex items-center px-4 py-2 bg-red-100 border border-red-300 rounded-md font-semibold text-xs text-red-700 uppercase tracking-widest hover:bg-red-200 active:bg-red-300 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    ⚠️ Reportar problema con este pedido
                                </a>
                            </div>
                        </div>
                    </div>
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
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/pedidos/show.blade.php ENDPATH**/ ?>