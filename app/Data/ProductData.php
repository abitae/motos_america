<?php

namespace App\Data;

readonly class ProductData
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public string|int $id,
        public string $name,
        public ?string $brand,
        public ?string $type,
        public ?float $price,
        public ?string $image,
        public ?float $stock,
        public ?string $description,
        public ?string $code,
        public array $raw = [],
    ) {}

    /**
     * @return array{
     *     id: string|int,
     *     name: string,
     *     brand: ?string,
     *     type: ?string,
     *     price: ?float,
     *     image: ?string,
     *     stock: ?float,
     *     description: ?string,
     *     code: ?string
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'brand' => $this->brand,
            'type' => $this->type,
            'price' => $this->price,
            'image' => $this->image,
            'stock' => $this->stock,
            'description' => $this->description,
            'code' => $this->code,
        ];
    }
}
