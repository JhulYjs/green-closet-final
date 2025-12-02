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
            <?php echo e(__('Historial de Pedidos')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" style="background: linear-gradient(135deg, #F5F1E6 0%, #E8DFCA 100%); min-height: 80vh;">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <?php if(session('status')): ?>
                <div class="mb-6 rounded-xl p-4 border-l-4" style="background-color: #E8F5E8; border-color: #8A9B68; color: #2E5C2E;" role="alert">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl">
                <div class="p-8">
                    <p class="text-sm font-semibold uppercase tracking-wider" style="color: #E2725B;">Mi Cuenta</p>
                    <h1 class="text-3xl md:text-4xl font-bold font-serif mt-1" style="color: #3E2723;">Historial de Pedidos</h1>

                    <?php if($pedidos->isEmpty()): ?>
                        <div class="mt-10 bg-white p-10 rounded-2xl text-center border-2 border-dashed" style="border-color: #E8DFCA;">
                            <div class="w-20 h-20 mx-auto rounded-full flex items-center justify-center" style="background-color: #F5F1E6;">
                                <svg class="h-10 w-10" style="color: #8A9B68;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold" style="color: #3E2723;">Aún no tienes pedidos</h3>
                            <p class="mt-2" style="color: #8A9B68;">¡Explora nuestra colección y encuentra tu próxima prenda!</p>
                            <a href="<?php echo e(route('home')); ?>" class="inline-block mt-6 px-8 py-3 rounded-full font-semibold text-sm transition-all duration-300 transform hover:scale-105"
                               style="background: linear-gradient(135deg, #E2725B 0%, #D4A017 100%); color: white; box-shadow: 0 4px 10px rgba(226, 114, 91, 0.3);">
                                Ver Colección
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="mt-10 overflow-hidden border rounded-2xl shadow-sm" style="border-color: #E8DFCA;">
                            <table class="min-w-full divide-y" style="border-color: #E8DFCA;">
                                <thead class="bg-white">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #E2725B; background-color: #F5F1E6;">Pedido #</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #E2725B; background-color: #F5F1E6;">Fecha</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #E2725B; background-color: #F5F1E6;">Total</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #E2725B; background-color: #F5F1E6;">Estado</th>
                                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #E2725B; background-color: #F5F1E6;">Detalles</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y" style="border-color: #E8DFCA;">
                                    <?php $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pedido): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="transition-colors duration-200 hover:bg-orange-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #3E2723;">#<?php echo e($pedido->id); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #8A9B68;"><?php echo e($pedido->fecha_pedido->format('d/m/Y H:i')); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold" style="color: #E2725B;">$<?php echo e(number_format($pedido->total, 2)); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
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
                                            </td>
                                             <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                 <a href="<?php echo e(route('mis-pedidos.show', $pedido)); ?>"
                                                    class="font-semibold transition-colors duration-200 hover:underline"
                                                    style="color: #D4A017;">
                                                    Ver detalles
                                                 </a>
                                             </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                    <div class="mt-8 text-center">
                        <a href="<?php echo e(route('home')); ?>" class="text-sm font-semibold transition-colors duration-200 flex items-center justify-center" style="color: #E2725B;">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Volver al inicio
                        </a>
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
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/pedidos/index.blade.php ENDPATH**/ ?>