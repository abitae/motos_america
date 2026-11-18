<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phones = collect($this->input('phones', []))
            ->map(fn (mixed $phone): string => trim((string) $phone))
            ->filter()
            ->values()
            ->all();

        $payload = ['phones' => $phones];

        if ($this->has('remove_logo_primary')) {
            $payload['remove_logo_primary'] = $this->boolean('remove_logo_primary');
        }

        if ($this->has('remove_logo_secondary')) {
            $payload['remove_logo_secondary'] = $this->boolean('remove_logo_secondary');
        }

        $this->merge($payload);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phones' => ['required', 'array', 'min:1'],
            'phones.*' => ['required', 'string', 'max:40'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'facebook' => ['required', 'url', 'max:255'],
            'email' => ['required', 'email', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'logo_primary' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'logo_secondary' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_logo_primary' => ['sometimes', 'boolean'],
            'remove_logo_secondary' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array{
     *     name: string,
     *     phones: list<string>,
     *     whatsapp: string,
     *     facebook: string,
     *     email: string,
     *     address: string,
     *     tagline: string
     * }
     */
    public function companyAttributes(): array
    {
        $phones = collect($this->input('phones', []))
            ->map(fn (mixed $phone): string => trim((string) $phone))
            ->filter()
            ->values()
            ->all();

        return [
            'name' => $this->string('name')->trim()->toString(),
            'phones' => $phones,
            'whatsapp' => $this->string('whatsapp')->trim()->toString(),
            'facebook' => $this->string('facebook')->trim()->toString(),
            'email' => $this->string('email')->trim()->toString(),
            'address' => $this->string('address')->trim()->toString(),
            'tagline' => $this->string('tagline')->trim()->toString(),
        ];
    }
}
