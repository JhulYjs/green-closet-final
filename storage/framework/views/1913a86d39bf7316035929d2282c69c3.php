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
        <div class="flex items-center space-x-3">
            <div class="p-3 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl shadow-lg">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                <?php echo e($producto->nombre); ?>

            </h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white to-gray-50 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-200">
                <div class="p-8">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        
                        
                        <div class="relative">
                            <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-6">
                                <img src="<?php echo e($producto->imagen_url ? (Str::startsWith($producto->imagen_url, 'http') ? $producto->imagen_url : asset('storage/' . $producto->imagen_url)) : asset('images/placeholder.png')); ?>" 
                                     alt="<?php echo e($producto->nombre); ?>" 
                                     class="w-full h-96 object-cover rounded-2xl shadow-md transform hover:scale-105 transition-transform duration-500"
                                     onerror="this.onerror=null; this.src='<?php echo e(asset('images/placeholder.png')); ?>';">
                                
                                
                                <?php if($producto->precio_oferta): ?>
                                    <div class="absolute top-8 right-8 bg-gradient-to-r from-red-500 to-pink-500 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg z-10">
                                        🔥 OFERTA ESPECIAL
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <div class="group" 
                             data-id="<?php echo e($producto->id); ?>"
                             data-nombre="<?php echo e($producto->nombre); ?>"
                             data-precio="<?php echo e($producto->precio_final); ?>"
                             data-imagen="<?php echo e(asset($producto->imagen_url)); ?>"
                             data-estado="<?php echo e($producto->estado); ?>"
                             data-talla="<?php echo e($producto->talla); ?>">

                            <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-8">
                                
                                <div class="mb-6">
                                    <h1 class="text-4xl md:text-5xl font-bold font-serif bg-gradient-to-r from-gray-800 to-emerald-700 bg-clip-text text-transparent">
                                        <?php echo e($producto->nombre); ?>

                                    </h1>
                                    
                                    
                                    <div class="flex items-center mt-4 space-x-4">
                                        <?php if($producto->precio_oferta): ?>
                                            <span class="font-bold text-4xl text-red-600">S/<?php echo e(number_format($producto->precio_oferta, 2)); ?></span>
                                            <span class="text-2xl text-gray-400 line-through">S/<?php echo e(number_format($producto->precio, 2)); ?></span>
                                        <?php else: ?>
                                            <span class="font-bold text-4xl text-emerald-600">S/<?php echo e(number_format($producto->precio, 2)); ?></span>
                                        <?php endif; ?>
                                        <span class="text-sm font-bold bg-gradient-to-r from-amber-500 to-orange-500 text-white px-4 py-2 rounded-full shadow-lg">
                                            <?php echo e($producto->estado); ?>

                                        </span>
                                    </div>
                                </div>

                                
                                <div class="mb-8">
                                    <h3 class="text-lg font-bold text-gray-800 mb-3">📖 Descripción</h3>
                                    <p class="text-gray-700 text-lg leading-relaxed"><?php echo nl2br(e($producto->descripcion)); ?></p>
                                </div>

                                
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 p-4 rounded-2xl border border-emerald-200">
                                        <p class="text-sm font-bold text-emerald-700">📏 TALLA</p>
                                        <p class="text-lg font-semibold text-gray-800"><?php echo e($producto->talla); ?></p>
                                    </div>
                                    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-4 rounded-2xl border border-blue-200">
                                        <p class="text-sm font-bold text-blue-700">⭐ CONDICIÓN</p>
                                        <p class="text-lg font-semibold text-gray-800"><?php echo e($producto->estado); ?></p>
                                    </div>
                                </div>

                                
                                <div class="space-y-4">
                                    
                                    <button class="add-to-cart-btn w-full bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-4 px-6 rounded-2xl font-bold text-lg hover:from-emerald-600 hover:to-teal-600 transform hover:-translate-y-1 transition-all duration-300 shadow-lg hover:shadow-xl">
                                        <svg class="w-6 h-6 mr-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        Agregar al Carrito
                                    </button>
                                    
                                    
                                    <button class="favorite-btn w-full bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 border border-gray-300 py-4 px-6 rounded-2xl font-bold text-lg hover:from-gray-200 hover:to-gray-300 transform hover:-translate-y-0.5 transition-all duration-300 shadow-md hover:shadow-lg" 
                                            data-id="<?php echo e($producto->id); ?>">
                                        <svg class="w-6 h-6 mr-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/>
                                        </svg>
                                        Añadir a Favoritos
                                    </button>
                                </div>

                                
                                <div class="mt-8 p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl border border-amber-200">
                                    <div class="flex items-center space-x-3">
                                        <span class="text-2xl">🚚</span>
                                        <div>
                                            <p class="font-bold text-amber-800">Envío Rápido</p>
                                            <p class="text-sm text-amber-700">Recibe tu pedido en 24-48h</p>
                                        </div>
                                    </div>
                                </div>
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
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/productos/show.blade.php ENDPATH**/ ?>