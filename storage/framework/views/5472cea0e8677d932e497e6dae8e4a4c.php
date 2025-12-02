<div class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full overflow-hidden relative"
     data-id="<?php echo e($producto->id); ?>"
     data-nombre="<?php echo e($producto->nombre); ?>"
     data-precio="<?php echo e($producto->precio_final); ?>">

    
    <div class="relative w-full h-64 overflow-hidden bg-gray-100">
        <a href="<?php echo e(route('producto.show', $producto)); ?>" class="block h-full w-full">
            <img src="<?php echo e($producto->imagen_url_completa); ?>" 
                 alt="<?php echo e($producto->nombre); ?>"
                 class="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-500"
                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode($producto->nombre)); ?>&background=random&size=500';">
        </a>

        
        <?php if($producto->precio_oferta): ?>
            <div class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md z-10">
                OFERTA
            </div>
        <?php endif; ?>

        
        <button class="favorite-btn absolute top-3 left-3 bg-white/90 p-2 rounded-full text-gray-400 hover:text-red-500 hover:bg-white transition-all shadow-sm z-10"
                data-id="<?php echo e($producto->id); ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/>
            </svg>
        </button>
    </div>

    
    <div class="p-4 flex flex-col flex-grow justify-between">
        <div>
            <h3 class="font-bold text-gray-800 text-lg leading-tight line-clamp-2 mb-1">
                <a href="<?php echo e(route('producto.show', $producto)); ?>" class="hover:text-emerald-600 transition-colors">
                    <?php echo e($producto->nombre); ?>

                </a>
            </h3>
            <p class="text-sm text-gray-500 mb-3"><?php echo e($producto->categoria ? $producto->categoria->nombre : 'Moda'); ?></p>
        </div>

        <div>
            
            <div class="flex items-end justify-between mb-4">
                <div class="flex flex-col">
                    <?php if($producto->precio_oferta): ?>
                        <span class="text-xs text-gray-400 line-through">S/<?php echo e(number_format($producto->precio, 2)); ?></span>
                        <span class="text-xl font-bold text-red-600">S/<?php echo e(number_format($producto->precio_oferta, 2)); ?></span>
                    <?php else: ?>
                        <span class="text-xl font-bold text-gray-900">S/<?php echo e(number_format($producto->precio, 2)); ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex gap-2">
                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md font-medium border border-gray-200">
                        <?php echo e($producto->talla); ?>

                    </span>
                    <span class="px-2 py-1 bg-emerald-50 text-emerald-700 text-xs rounded-md font-medium border border-emerald-100">
                        <?php echo e($producto->estado); ?>

                    </span>
                </div>
            </div>

            
            <?php if($producto->estado === 'Vendido'): ?>
                <button disabled class="w-full bg-gray-300 text-white py-3 rounded-xl font-bold text-sm cursor-not-allowed">
                    Agotado
                </button>
            <?php else: ?>
                <button class="add-to-cart-btn w-full bg-emerald-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-emerald-700 active:scale-95 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                        data-id="<?php echo e($producto->id); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Agregar al Carrito
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/productos/partials/card.blade.php ENDPATH**/ ?>