<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UpdateSiteBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'slides' => ['required', 'array', 'min:1', 'max:8'],
            'slides.*.id' => ['required', 'string', 'max:64'],
            'slides.*.eyebrow' => ['required', 'string', 'max:120'],
            'slides.*.title' => ['required', 'string', 'max:120'],
            'slides.*.title_accent' => ['required', 'string', 'max:120'],
            'slides.*.subtitle' => ['required', 'string', 'max:255'],
            'slides.*.cta_primary' => ['required', 'string', 'max:80'],
            'slides.*.cta_secondary' => ['required', 'string', 'max:80'],
            'slides.*.image_path' => ['nullable', 'string', 'max:255'],
            'slides.*.remove_image' => ['sometimes', 'boolean'],
            'slides.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $slides = collect($this->input('slides', []))
            ->map(function (mixed $slide): array {
                $slide = is_array($slide) ? $slide : [];

                return [
                    ...$slide,
                    'id' => filled($slide['id'] ?? null) ? (string) $slide['id'] : (string) Str::uuid(),
                    'remove_image' => filter_var($slide['remove_image'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ];
            })
            ->values()
            ->all();

        $this->merge([
            'slides' => $slides,
        ]);
    }

    /**
     * @return list<array{
     *     id: string,
     *     eyebrow: string,
     *     title: string,
     *     title_accent: string,
     *     subtitle: string,
     *     cta_primary: string,
     *     cta_secondary: string,
     *     image_path: string|null,
     *     remove_image: bool,
     *     image: UploadedFile|null
     * }>
     */
    public function slidesPayload(): array
    {
        /** @var list<array<string, mixed>> $slides */
        $slides = $this->validated('slides');

        return collect($slides)
            ->map(function (array $slide, int $index): array {
                /** @var UploadedFile|null $image */
                $image = $this->file("slides.$index.image");

                return [
                    'id' => (string) $slide['id'],
                    'eyebrow' => trim((string) $slide['eyebrow']),
                    'title' => trim((string) $slide['title']),
                    'title_accent' => trim((string) $slide['title_accent']),
                    'subtitle' => trim((string) $slide['subtitle']),
                    'cta_primary' => trim((string) $slide['cta_primary']),
                    'cta_secondary' => trim((string) $slide['cta_secondary']),
                    'image_path' => filled($slide['image_path'] ?? null)
                        ? (string) $slide['image_path']
                        : null,
                    'remove_image' => (bool) ($slide['remove_image'] ?? false),
                    'image' => $image,
                ];
            })
            ->values()
            ->all();
    }
}
