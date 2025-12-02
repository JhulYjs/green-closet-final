<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAIService
{
    protected $apiKey;
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
        
        if (!$this->apiKey) {
            Log::warning('GEMINI_API_KEY no está configurada en el archivo .env');
        }
    }

    public function generateOutfits($productos, $estilo, $ocasion, $temporada, $colores = '', $preferencias = '')
    {
        if (!$this->apiKey) {
            Log::info('Usando outfits de fallback - GEMINI_API_KEY no configurada');
            return $this->generateFallbackOutfits($productos);
        }

        try {
            $productosData = $this->prepareProductosData($productos);
            $prompt = $this->buildOutfitPrompt($productosData, $estilo, $ocasion, $temporada, $colores, $preferencias);

            Log::info('Enviando solicitud a Gemini AI', [
                'productos_count' => count($productosData),
                'estilo' => $estilo,
                'ocasion' => $ocasion
            ]);

            $response = Http::timeout(30)->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 2048,
                ]
            ]);

            if ($response->successful()) {
                Log::info('Respuesta exitosa de Gemini AI');
                return $this->parseAIResponse($response->json(), $productos);
            } else {
                Log::error('Error en respuesta de Gemini AI', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return $this->generateFallbackOutfits($productos);
            }

        } catch (\Exception $e) {
            Log::error('Error con Gemini AI: ' . $e->getMessage());
            return $this->generateFallbackOutfits($productos);
        }
    }

    private function prepareProductosData($productos)
    {
        return $productos->map(function($producto) {
            return [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'tipo_prenda' => $producto->tipo_prenda,
                'tipo_prenda_texto' => $producto->tipo_prenda_texto,
                'categoria' => 'Prenda de vestir',
                'precio' => $producto->precio_final,
                'talla' => $producto->talla,
                'estado' => $producto->estado,
                'imagen_url' => $producto->imagen_url,
                'descripcion' => $producto->descripcion,
                'colores' => $this->extraerColores($producto->nombre)
            ];
        })->toArray();
    }

    private function buildOutfitPrompt($productos, $estilo, $ocasion, $temporada, $colores, $preferencias)
    {
        return "
        Eres un estilista profesional de moda. Basándote en los productos disponibles, crea entre 3 y 5 outfits COMPLETOS y COHERENTES.

        PRODUCTOS DISPONIBLES:
        " . json_encode($productos, JSON_PRETTY_PRINT) . "

        REGLAS ESTRICTAS PARA CADA OUTFIT:
        1. CADA OUTFIT DEBE SER UNA COMBINACIÓN COMPLETA que incluya:
           - 1 prenda SUPERIOR (camiseta, blusa, polo, camisa, etc.)
           - 1 prenda INFERIOR (pantalón, falda, short, jeans, etc.) 
           - 1 CALZADO (zapatos, zapatillas, sandalias, etc.)
           - 0-1 ACCESORIOS (opcional, si hay disponibles)
           - 0-1 ABRIGOS (opcional, según temporada y ocasión)

        2. NO repitas la misma prenda en múltiples outfits
        3. Las combinaciones deben ser prácticas y usables en la vida real
        4. Considera la coherencia de estilos y colores
        5. Adapta los outfits a la temporada: {$temporada}
        6. Considera la ocasión: {$ocasion}
        7. Sigue el estilo: {$estilo}
        8. Usa los colores preferidos: {$colores}
        9. Toma en cuenta: {$preferencias}

        ESTRUCTURA OBLIGATORIA DE OUTFITS:
        - Cada outfit debe tener al menos 3 prendas (superior + inferior + calzado)
        - Puedes agregar accesorios o abrigos si son apropiados
        - Los vestidos cuentan como superior+inferior juntos

        FORMATO DE RESPUESTA ESTRICTO - SOLO JSON:
        {
            \"outfits\": [
                {
                    \"nombre\": \"Nombre creativo del outfit\",
                    \"descripcion\": \"Breve descripción de por qué funciona esta combinación\",
                    \"prendas\": [id_superior, id_inferior, id_calzado, id_accesorio(opcional), id_abrigo(opcional)]
                }
            ]
        }

        Solo devuelve el JSON, sin texto adicional. Asegúrate de que cada outfit sea coherente y usable.
        ";
    }

    private function extraerColores($nombre)
    {
        $colores = ['negro', 'blanco', 'azul', 'rojo', 'verde', 'amarillo', 'rosa', 'gris', 'marrón', 'beige', 'navy', 'crema', 'vino', 'coral', 'turquesa', 'lila', 'mostaza', 'menta'];
        $encontrados = [];
        
        foreach ($colores as $color) {
            if (stripos($nombre, $color) !== false) {
                $encontrados[] = $color;
            }
        }
        
        return $encontrados;
    }

    private function parseAIResponse($response, $productos)
    {
        try {
            $text = $response['candidates'][0]['content']['parts'][0]['text'] ?? '';
            
            // Limpiar el texto y extraer JSON
            $jsonStart = strpos($text, '{');
            $jsonEnd = strrpos($text, '}');
            
            if ($jsonStart !== false && $jsonEnd !== false) {
                $jsonString = substr($text, $jsonStart, $jsonEnd - $jsonStart + 1);
                $outfitsData = json_decode($jsonString, true);
                
                if (isset($outfitsData['outfits'])) {
                    return $this->enrichOutfitsWithProducts($outfitsData['outfits'], $productos);
                }
            }
            
            return $this->generateFallbackOutfits($productos);
            
        } catch (\Exception $e) {
            Log::error('Error parseando respuesta de IA: ' . $e->getMessage());
            return $this->generateFallbackOutfits($productos);
        }
    }

    private function enrichOutfitsWithProducts($outfits, $productos)
    {
        foreach ($outfits as &$outfit) {
            $outfit['prendas_detalles'] = [];
            foreach ($outfit['prendas'] as $productoId) {
                $producto = $productos->firstWhere('id', $productoId);
                if ($producto) {
                    $outfit['prendas_detalles'][] = $producto;
                }
            }
        }
        
        return $outfits;
    }
      private function generateFallbackOutfits($productos)
    {
        // Separar por categorías
        $superiores = $productos->filter(fn($p) => $p->esSuperior() || $p->esVestido());
        $inferiores = $productos->filter(fn($p) => $p->esInferior());
        $calzados = $productos->filter(fn($p) => $p->esCalzado());
        $accesorios = $productos->filter(fn($p) => $p->esAccesorio());
        $abrigos = $productos->filter(fn($p) => $p->esAbrigo());

        $outfits = [];
        $prendasUsadas = [];

        // Definir colores neutros que combinan con todo
        $neutros = ['negro', 'blanco', 'gris', 'beige', 'denim', 'azul', 'navy'];

        // Función auxiliar para encontrar coincidencia de color
        $findMatching = function($targetCollection, $sourceItem) use ($neutros, &$prendasUsadas) {
            // 1. Intentar encontrar mismo color
            $sourceColors = $this->extraerColores($sourceItem->nombre);
            
            $match = $targetCollection->first(function($item) use ($sourceColors, $prendasUsadas) {
                if (in_array($item->id, $prendasUsadas)) return false;
                $itemColors = $this->extraerColores($item->nombre);
                return !empty(array_intersect($sourceColors, $itemColors));
            });

            if ($match) return $match;

            // 2. Intentar encontrar neutro si la prenda fuente no es neutra
            $isSourceNeutral = !empty(array_intersect($sourceColors, $neutros));
            if (!$isSourceNeutral) {
                $match = $targetCollection->first(function($item) use ($neutros, $prendasUsadas) {
                    if (in_array($item->id, $prendasUsadas)) return false;
                    $itemColors = $this->extraerColores($item->nombre);
                    return !empty(array_intersect($itemColors, $neutros));
                });
                if ($match) return $match;
            }

            // 3. Fallback: cualquiera disponible no usada
            return $targetCollection->first(fn($item) => !in_array($item->id, $prendasUsadas));
        };

        // Generar hasta 4 outfits
        for ($i = 1; $i <= 4; $i++) {
            // Intentar iniciar con una prenda superior no usada
            $superior = $superiores->first(fn($item) => !in_array($item->id, $prendasUsadas));
            
            // Si no hay superiores nuevas, intentar reutilizar (shuffle para variedad)
            if (!$superior) {
                $superior = $superiores->shuffle()->first();
            }

            if (!$superior) break; // No hay prendas superiores en absoluto

            $prendasOutfit = [$superior];
            $prendasUsadas[] = $superior->id;

            // Buscar inferior que combine
            if (!$superior->esVestido()) {
                $inferior = $findMatching($inferiores, $superior);
                if ($inferior) {
                    $prendasOutfit[] = $inferior;
                    $prendasUsadas[] = $inferior->id;
                }
            }

            // Buscar calzado que combine con la superior (o inferior)
            $calzado = $findMatching($calzados, $superior);
            if ($calzado) {
                $prendasOutfit[] = $calzado;
                $prendasUsadas[] = $calzado->id;
            }

            // Agregar abrigo opcionalmente (50% probabilidad o si hace frío - simulado)
            if ($i % 2 == 0 && $abrigos->isNotEmpty()) {
                $abrigo = $findMatching($abrigos, $superior);
                if ($abrigo) {
                    $prendasOutfit[] = $abrigo;
                    $prendasUsadas[] = $abrigo->id;
                }
            }

            // Validar que el outfit tenga lo mínimo necesario
            $minPrendas = $superior->esVestido() ? 2 : 3; // Vestido+Calzado o Sup+Inf+Calzado
            
            if (count($prendasOutfit) >= $minPrendas) {
                $outfits[] = [
                    'nombre' => "Outfit Estilo " . ($i == 1 ? 'Casual' : ($i == 2 ? 'Chic' : 'Urbano')),
                    'descripcion' => "Una combinación pensada para resaltar tu estilo.",
                    'prendas_detalles' => $prendasOutfit
                ];
            }
        }

        // Si no se generó nada (ej. falta de stock), fallback al método simple de shuffle
        if (empty($outfits)) {
             // Lógica mínima de rescate
             $productosSample = $productos->shuffle()->take(3);
             if ($productosSample->isNotEmpty()) {
                 $outfits[] = [
                    'nombre' => 'Selección Express',
                    'descripcion' => 'Prendas destacadas de nuestra colección.',
                    'prendas_detalles' => $productosSample->values()
                 ];
             }
        }

        return ['outfits' => $outfits];
    }
}