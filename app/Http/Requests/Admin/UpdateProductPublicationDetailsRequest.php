<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductPublicationDetailsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $payload = [
            'publication_price' => $this->filled('publication_price')
                ? $this->input('publication_price')
                : null,
            'previous_price' => $this->filled('previous_price')
                ? $this->input('previous_price')
                : null,
            'is_offer' => $this->boolean('is_offer'),
        ];

        if ($this->has('is_published')) {
            $payload['is_published'] = $this->boolean('is_published');
        }

        $this->merge($payload);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'publication_price' => ['nullable', 'numeric', 'min:0'],
            'previous_price' => ['nullable', 'numeric', 'min:0'],
            'is_offer' => ['required', 'boolean'],
            'characteristics' => ['nullable', 'array'],
            'characteristics.*' => ['nullable', 'string', 'max:255'],
            'colors' => ['nullable', 'array'],
            'colors.*.name' => ['nullable', 'string', 'max:120'],
            'colors.*.hex' => ['nullable', 'string', 'max:20'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array{
     *     publication_price: float|null,
     *     previous_price: float|null,
     *     is_offer: bool,
     *     characteristics: list<string>,
     *     colors: list<array{name: string, hex: string|null}>,
     *     is_published?: bool
     * }
     */
    public function publicationAttributes(): array
    {
        $characteristics = collect($this->input('characteristics', []))
            ->map(fn (mixed $item): string => trim((string) $item))
            ->filter()
            ->values()
            ->all();

        $colors = collect($this->input('colors', []))
            ->filter(fn (mixed $color): bool => is_array($color) && filled(trim((string) ($color['name'] ?? ''))))
            ->map(fn (array $color): array => [
                'name' => trim((string) $color['name']),
                'hex' => filled($color['hex'] ?? null) ? trim((string) $color['hex']) : null,
            ])
            ->values()
            ->all();

        $attributes = [
            'publication_price' => $this->filled('publication_price')
                ? $this->float('publication_price')
                : null,
            'previous_price' => $this->filled('previous_price')
                ? $this->float('previous_price')
                : null,
            'is_offer' => $this->boolean('is_offer'),
            'characteristics' => $characteristics,
            'colors' => $colors,
        ];

        if ($this->has('is_published')) {
            $attributes['is_published'] = $this->boolean('is_published');
        }

        return $attributes;
    }
}
