<?php $__env->startSection('title', 'Mensajes de Soporte'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white p-6 rounded-lg border border-brand-100 shadow-sm">
        <h2 class="text-xl font-semibold text-brand-800 mb-4">Mensajes de Soporte Recibidos</h2>

        
        

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-brand-100">
                <thead class="bg-brand-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-600 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-600 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-600 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-600 uppercase tracking-wider">Mensaje</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-600 uppercase tracking-wider">Estado</th> 
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-brand-100">
                    <?php $__empty_1 = true; $__currentLoopData = $mensajes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mensaje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-6 py-4 text-sm text-brand-900"><?php echo e($mensaje->id); ?></td>
                            <td class="px-6 py-4 text-sm text-brand-500 whitespace-nowrap"><?php echo e($mensaje->created_at->format('d/m/Y H:i')); ?></td>
                            <td class="px-6 py-4 text-sm text-brand-700"><?php echo e($mensaje->nombre_completo); ?></td>
                            <td class="px-6 py-4 text-sm text-brand-700"><?php echo e($mensaje->email); ?></td>
                            <td class="px-6 py-4 text-sm text-brand-700 max-w-md whitespace-normal break-words"><?php echo e($mensaje->mensaje); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <?php if($mensaje->leido): ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Leído</span>
                                <?php else: ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-6 py-4 text-sm font-medium">
                                <form action="<?php echo e(route('admin.soporte.leido', $mensaje)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="text-brand-600 hover:text-brand-900">
                                        <?php echo e($mensaje->leido ? 'Marcar como Pendiente' : 'Marcar como Leído'); ?>

                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-brand-500">No se han recibido mensajes de soporte.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
             
            
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/admin/soporte/index.blade.php ENDPATH**/ ?>