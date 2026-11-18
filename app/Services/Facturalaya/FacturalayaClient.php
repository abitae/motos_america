<?php

namespace App\Services\Facturalaya;

use App\Data\ProductData;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FacturalayaClient
{
    private const CHUNK_SIZE = 50;

    public function __construct(
        private ProductMapper $mapper,
    ) {}

    /**
     * @return array{total: int, error: ?string}
     */
    public function countProducts(): array
    {
        $cacheKey = 'mycompany.products.count.'.$this->token();

        try {
            $payload = $this->rememberSuccessfulPayload(
                $cacheKey,
                fn (): array => $this->request('get_num_productos', [
                    'token_contribuyente' => $this->token(),
                ]),
            );

            if (($payload['respuesta'] ?? null) === 'error') {
                return [
                    'total' => 0,
                    'error' => (string) ($payload['mensaje'] ?? 'No se pudo obtener el total del catálogo.'),
                ];
            }

            $total = $payload['total'] ?? $payload['data'] ?? 0;

            return [
                'total' => is_numeric($total) ? (int) $total : 0,
                'error' => null,
            ];
        } catch (RuntimeException|ConnectionException $exception) {
            Log::warning('MyCompany count products failed', [
                'message' => $exception->getMessage(),
            ]);

            return [
                'total' => 0,
                'error' => 'No se pudo obtener el total del catálogo.',
            ];
        }
    }

    /**
     * @return array{products: Collection<int, ProductData>, error: ?string}
     */
    public function listProducts(int $limiteInferior = 1, int $limiteSuperior = 50): array
    {
        $cacheKey = sprintf(
            'mycompany.products.%d.%d.%s',
            $limiteInferior,
            $limiteSuperior,
            $this->token(),
        );

        try {
            $payload = $this->rememberSuccessfulPayload(
                $cacheKey,
                fn (): array => $this->request('get_productos', [
                    'limite_inferior' => $limiteInferior,
                    'limite_superior' => $limiteSuperior,
                ]),
            );

            if (($payload['respuesta'] ?? null) === 'error') {
                return [
                    'products' => collect(),
                    'error' => (string) ($payload['mensaje'] ?? 'No se pudo cargar el catálogo.'),
                ];
            }

            return [
                'products' => $this->mapper->mapMany($payload),
                'error' => null,
            ];
        } catch (RuntimeException|ConnectionException $exception) {
            Log::warning('MyCompany list products failed', [
                'message' => $exception->getMessage(),
            ]);

            return [
                'products' => collect(),
                'error' => 'No se pudo conectar con el catálogo. Intenta de nuevo en unos minutos.',
            ];
        }
    }

    /**
     * @return array{products: Collection<int, ProductData>, total: int, error: ?string}
     */
    public function allProducts(): array
    {
        $cacheKey = 'mycompany.products.all.'.$this->token();

        /** @var array{products: list<array<string, mixed>>, total: int}|null $cached */
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return [
                'products' => collect($cached['products'])
                    ->map(fn (array $item): ProductData => $this->mapper->mapOne($item))
                    ->values(),
                'total' => $cached['total'],
                'error' => null,
            ];
        }

        $count = $this->countProducts();

        if ($count['error'] !== null && $count['total'] === 0) {
            $fallback = $this->listProducts(1, self::CHUNK_SIZE);

            return [
                'products' => $fallback['products'],
                'total' => $fallback['products']->count(),
                'error' => $fallback['error'] ?? $count['error'],
            ];
        }

        $total = max(0, $count['total']);
        $products = collect();
        $error = null;

        for ($from = 1; $from <= max($total, 1); $from += self::CHUNK_SIZE) {
            $to = min($from + self::CHUNK_SIZE - 1, max($total, self::CHUNK_SIZE));
            $chunk = $this->listProducts($from, $to);

            if ($chunk['error'] !== null) {
                $error = $chunk['error'];
                break;
            }

            $products = $products->concat($chunk['products']);

            if ($chunk['products']->isEmpty()) {
                break;
            }
        }

        $products = $products
            ->unique(fn (ProductData $product): string => (string) $product->id)
            ->values();

        if ($error === null) {
            Cache::put(
                $cacheKey,
                [
                    'products' => $products->map->raw->all(),
                    'total' => $total > 0 ? $total : $products->count(),
                ],
                now()->addSeconds((int) config('services.mycompany.cache_seconds', 300)),
            );
        }

        return [
            'products' => $products,
            'total' => $total > 0 ? $total : $products->count(),
            'error' => $error,
        ];
    }

    /**
     * @return array{product: ?ProductData, error: ?string}
     */
    public function getProduct(string|int $id): array
    {
        $cacheKey = 'mycompany.product.'.$id;

        try {
            $payload = $this->rememberSuccessfulPayload(
                $cacheKey,
                fn (): array => $this->request('get_producto', [
                    'token_contribuyente' => $this->token(),
                    'id' => is_numeric($id) ? (int) $id : $id,
                ]),
            );

            if (($payload['respuesta'] ?? null) === 'error') {
                return [
                    'product' => null,
                    'error' => (string) ($payload['mensaje'] ?? 'Producto no encontrado.'),
                ];
            }

            return [
                'product' => $this->mapper->mapOneFromPayload($payload),
                'error' => null,
            ];
        } catch (RuntimeException|ConnectionException $exception) {
            Log::warning('MyCompany get product failed', [
                'id' => $id,
                'message' => $exception->getMessage(),
            ]);

            return [
                'product' => null,
                'error' => 'No se pudo cargar el producto.',
            ];
        }
    }

    /**
     * @param  callable(): array<string, mixed>  $callback
     * @return array<string, mixed>
     */
    private function rememberSuccessfulPayload(string $cacheKey, callable $callback): array
    {
        /** @var array<string, mixed>|null $cached */
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        $payload = $callback();

        if (($payload['respuesta'] ?? null) !== 'error') {
            Cache::put(
                $cacheKey,
                $payload,
                now()->addSeconds((int) config('services.mycompany.cache_seconds', 300)),
            );
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function request(string $endpoint, array $body): array
    {
        $response = $this->http()->post('/'.$endpoint, $body);

        if (! $response->successful()) {
            throw new RuntimeException('MyCompany HTTP '.$response->status());
        }

        $json = $response->json();

        if (! is_array($json)) {
            throw new RuntimeException('MyCompany returned an invalid payload.');
        }

        return $json;
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl())
            ->acceptJson()
            ->asJson()
            ->withToken($this->token())
            ->withHeaders([
                'cache-control' => 'no-cache',
            ])
            ->withOptions([
                'verify' => false,
            ])
            ->connectTimeout(5)
            ->timeout(30)
            ->retry(2, 200, throw: false);
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.mycompany.base_url'), '/');
    }

    private function token(): string
    {
        return (string) config('services.mycompany.token');
    }
}
