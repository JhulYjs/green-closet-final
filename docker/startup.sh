#!/bin/bash
set -e

echo "🚀 Arrancando contenedor..."

# 1. Configurar puerto de Apache para Cloud Run
sed -i "s/80/$PORT/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# 2. Asegurar directorios de almacenamiento
mkdir -p storage/framework/{sessions,views,cache}
mkdir -p storage/logs
mkdir -p bootstrap/cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 3. Limpiar caché agresivamente
php artisan config:clear || echo "Fallo al limpiar config"
php artisan cache:clear || echo "Fallo al limpiar cache"

# 4. Cachear configuración (Vital para producción)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Enlace simbólico
php artisan storage:link || true

# 6. Iniciar Apache en primer plano
echo "✅ Iniciando Apache en el puerto $PORT..."
exec apache2-foreground