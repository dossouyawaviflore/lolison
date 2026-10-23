<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', 'unique:products,slug,' . $productId],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku,' . $productId],
            'brand' => ['nullable', 'string', 'max:200'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'sale_starts_at' => ['nullable', 'date'],
            'sale_ends_at' => ['nullable', 'date', 'after_or_equal:sale_starts_at'],
            'manage_stock' => ['boolean'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'min_stock' => ['nullable', 'integer', 'min:0'],
            'has_expiration' => ['boolean'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'featured' => ['boolean'],
            'status' => ['boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'La catégorie est requise.',
            'name.required' => 'Le nom du produit est requis.',
            'slug.required' => 'Le slug est requis.',
            'slug.unique' => 'Ce slug est déjà utilisé.',
            'sku.required' => 'Le SKU est requis.',
            'sku.unique' => 'Ce SKU est déjà utilisé.',
            'price.required' => 'Le prix est requis.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'sale_price.lt' => 'Le prix promotionnel doit être inférieur au prix normal.',
            'images.*.image' => 'Le fichier doit être une image.',
            'images.*.mimes' => 'L\'image doit être au format jpeg, png, jpg ou webp.',
            'images.*.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ];
    }
}
