<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Producto extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'productos';

    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = null;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'precio_oferta',
        'talla',
        'estado',
        'imagen_url',
        'categoria_id',
        'usuario_id',
        'estado_aprobacion',
        'fecha_aprobacion',
        'motivo_rechazo',
        'tipo_prenda',
    ];

    public function getImagenUrlCompletaAttribute()
    {
        // 1. Si no hay imagen, devolver placeholder
        if (empty($this->imagen_url)) {
            return asset('images/placeholder.png'); 
        }

        // 2. Si ya es una URL completa (ej. http...), devolverla tal cual
        if (\Illuminate\Support\Str::startsWith($this->imagen_url, 'http')) {
            return $this->imagen_url;
        }

        // 3. AQUÍ EL CAMBIO: Usar Storage::url() en lugar de asset()
        // Esto generará automáticamente la URL de Google Cloud cuando estés en producción
        return asset('storage/' . $this->imagen_url);
    }

    /**
     * Define the relationship inverse: A product belongs to a user (seller).
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [                         // <-- ADD THIS PROPERTY
        'fecha_creacion' => 'datetime',       // <-- Tell Laravel this is a date/time
        'precio' => 'decimal:2',              // Optional: Cast prices too for consistency
        'precio_oferta' => 'decimal:2',       // Optional: Cast prices too for consistency
        'precio_final' => 'decimal:2',        // Optional: Cast prices too for consistency
    ];  
    
     // MÉTODOS NUEVOS PARA TIPOS DE PRENDA
    public function esSuperior(): bool
    {
        return $this->tipo_prenda === 'superior';
    }

    public function esInferior(): bool
    {
        return $this->tipo_prenda === 'inferior';
    }

    public function esCalzado(): bool
    {
        return $this->tipo_prenda === 'calzado';
    }

    public function esAccesorio(): bool
    {
        return $this->tipo_prenda === 'accesorio';
    }

    public function esAbrigo(): bool
    {
        return $this->tipo_prenda === 'abrigo';
    }

    public function esVestido(): bool
    {
        return $this->tipo_prenda === 'vestido';
    }

    public function getTipoPrendaTextoAttribute(): string
    {
        $tipos = [
            'superior' => 'Parte Superior',
            'inferior' => 'Parte Inferior', 
            'calzado' => 'Calzado',
            'accesorio' => 'Accesorio',
            'abrigo' => 'Abrigo',
            'vestido' => 'Vestido',
            'otros' => 'Otros'
        ];
        
        return $tipos[$this->tipo_prenda] ?? 'No especificado';
    }
// <-- END ADDITION

    //MÉTODOS NUEVOS
    public function estaPendiente(): bool
    {
        return $this->estado_aprobacion === 'pendiente';
    }

    public function estaAprobado(): bool
    {
        return $this->estado_aprobacion === 'aprobado';
    }

    public function estaRechazado(): bool
    {
        return $this->estado_aprobacion === 'rechazado';
    }

    public function scopeAprobados($query)
    {
        return $query->where('estado_aprobacion', 'aprobado');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado_aprobacion', 'pendiente');
    }

    public function scopeRechazados($query)
    {
        return $query->where('estado_aprobacion', 'rechazado');
    }

    public function scopeRecientesAprobados($query, $dias = 7)
    {
        return $query->aprobados()
                    ->where('fecha_aprobacion', '>=', now()->subDays($dias));
    }
}