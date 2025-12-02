<?php $__env->startSection('title', 'Rechazar Producto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-900">Rechazar Producto</h2>
            <p class="text-gray-600 text-sm mt-1">Especifica el motivo del rechazo</p>
        </div>

        <!-- Información del Producto -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex items-center space-x-4">
                <img src="<?php echo e(asset('storage/' . $producto->imagen_url)); ?>" 
                     alt="<?php echo e($producto->nombre); ?>" 
                     class="w-16 h-20 object-cover rounded border border-gray-200">
                <div>
                    <h3 class="font-semibold text-gray-900"><?php echo e($producto->nombre); ?></h3>
                    <p class="text-sm text-gray-600">Precio: $<?php echo e(number_format($producto->precio_final, 2)); ?></p>
                    <p class="text-sm text-gray-600">Vendedor: <?php echo e(optional($producto->usuario)->nombre_completo ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <!-- Formulario de Rechazo -->
        <form action="<?php echo e(route('admin.productos.rechazar', $producto)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            
            <div class="mb-6">
                <label for="motivo_rechazo" class="block text-sm font-medium text-gray-700 mb-2">
                    Motivo del rechazo *
                </label>
                <textarea name="motivo_rechazo" id="motivo_rechazo" rows="4"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500"
                          placeholder="Explica por qué estás rechazando este producto..."
                          required></textarea>
                <?php $__errorArgs = ['motivo_rechazo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="<?php echo e(route('admin.productos.pendientes')); ?>"
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                        onclick="return confirm('¿Estás seguro de que quieres rechazar este producto?')">
                    Rechazar Producto
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/admin/productos/rechazar.blade.php ENDPATH**/ ?>