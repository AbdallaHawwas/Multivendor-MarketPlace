<?php

namespace App\Http\Requests\Listings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'city_id' => ['required', 'exists:cities,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'is_negotiable' => ['sometimes', 'boolean'],
            'condition' => ['required', Rule::in(['new', 'used'])],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_whatsapp' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'attributes' => ['sometimes', 'array'],
            'attributes.*.category_attribute_id' => ['required_with:attributes', 'exists:category_attributes,id'],
            'attributes.*.value' => ['required_with:attributes', 'string'],
            'images' => ['sometimes', 'array', 'max:10'],
            'images.*' => ['string', 'max:500'],
        ];
    }
}
