<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tus Outfits - GreenCloset</title>

    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0fdf4 100%);
        }
        .outfit-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .outfit-card:hover {
            transform: translateY(-8px);
            border-color: #10b981;
            box-shadow: 0 25px 50px rgba(16, 185, 129, 0.15);
        }
        .product-image {
            transition: transform 0.3s ease;
        }
        .product-image:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="font-sans antialiased gradient-bg min-h-screen">
    
    <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="text-center mb-12 px-4">
                <div class="inline-flex items-center bg-white px-6 py-3 rounded-2xl shadow-lg border border-emerald-100 mb-6">
                    <svg class="w-6 h-6 text-emerald-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    <span class="text-lg font-bold text-emerald-600">Outfits Generados por IA</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 font-serif mb-4">
                    Tus Outfits Personalizados
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Combinaciones únicas creadas especialmente para ti
                </p>
            </div>

            
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8 px-4">
                <?php $__empty_1 = true; $__currentLoopData = $outfits['outfits'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $outfit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="outfit-card rounded-2xl p-6 shadow-lg">
                    
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 font-serif mb-2"><?php echo e($outfit['nombre']); ?></h3>
                        <p class="text-gray-600 leading-relaxed"><?php echo e($outfit['descripcion']); ?></p>
                    </div>

                    
                    <div class="grid grid-cols-1 gap-4 mb-6">
                        <?php $__currentLoopData = $outfit['prendas_detalles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white rounded-xl p-4 border border-gray-200 hover:border-emerald-300 transition-all duration-200">
                            <div class="flex items-center space-x-4">
                                
                                <div class="flex-shrink-0">
                                <?php
                                    // Usamos la misma lógica que en el catálogo
                                    $imageUrl = \Illuminate\Support\Str::startsWith($producto->imagen_url, 'http') 
                                        ? $producto->imagen_url 
                                        : asset('storage/' . $producto->imagen_url);
                                ?>
                                    <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($producto->nombre); ?>" 
                                         class="w-16 h-16 object-cover rounded-lg product-image">
                                </div>
                                
                                
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-800 truncate"><?php echo e($producto->nombre); ?></h4>
                                    <p class="text-sm text-gray-600">Talla: <?php echo e($producto->talla); ?></p>
                                    <p class="text-lg font-bold text-emerald-600">S/<?php echo e(number_format($producto->precio_final, 2)); ?></p>
                                </div>
                            </div>
                            
                            
                            <div class="flex space-x-2 mt-3">
                                <a href="<?php echo e(route('producto.show', $producto)); ?>" 
                                   class="flex-1 bg-emerald-500 text-white text-center py-2 px-3 rounded-lg text-sm font-semibold hover:bg-emerald-600 transition-colors">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>               
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                
                <div class="col-span-full text-center py-12">
                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-200 max-w-md mx-auto">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">No se pudieron generar outfits</h3>
                        <p class="text-gray-600 mb-6">Intenta con diferentes preferencias</p>
                        <a href="<?php echo e(route('outfits.generator')); ?>" 
                           class="bg-emerald-500 text-white py-3 px-6 rounded-xl font-semibold hover:bg-emerald-600 transition-colors inline-block">
                            Intentar Nuevamente
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            
            <?php if(!empty($outfits['outfits'])): ?>
            <div class="text-center mt-12 px-4">
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-emerald-200 max-w-2xl mx-auto">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">¿No te convencen estos outfits?</h3>
                    <p class="text-gray-600 mb-6">Nuestra IA puede crear combinaciones diferentes con tus preferencias</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="<?php echo e(route('outfits.generator')); ?>" 
                           class="bg-gradient-to-r from-emerald-500 to-teal-500 text-white py-3 px-8 rounded-xl font-semibold hover:from-emerald-600 hover:to-teal-600 transition-all duration-300 transform hover:-translate-y-0.5">
                            Generar Nuevos Outfits
                        </a>
                        <a href="<?php echo e(route('coleccion')); ?>" 
                           class="bg-gray-100 text-gray-700 py-3 px-8 rounded-xl font-semibold hover:bg-gray-200 transition-colors">
                            Explorar Catálogo
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add to cart functionality
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const productData = {
                        id: this.dataset.id,
                        nombre: this.dataset.nombre,
                        precio: this.dataset.precio,
                        imagen: this.dataset.imagen,
                        estado: this.dataset.estado,
                        talla: this.dataset.talla
                    };
                    
                    // Aquí puedes agregar la lógica para añadir al carrito
                    console.log('Añadir al carrito:', productData);
                    
                    // Mostrar feedback visual
                    const originalText = this.innerHTML;
                    this.innerHTML = '✓ Añadido';
                    this.style.backgroundColor = '#10b981';
                    this.style.color = 'white';
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.backgroundColor = '';
                        this.style.color = '';
                    }, 2000);
                });
            });
        });
    </script>
</body>
</html><?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/outfits/results.blade.php ENDPATH**/ ?>