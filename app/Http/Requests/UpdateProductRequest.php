<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
        $productId = $this->route('product')?->id;

        return [
            'name'        => 'required|string|max:255',
            'sku'         => "required|string|unique:products,sku,{$productId}",
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:0',
            'seuil_alert' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Le nom est requis',
            'sku.required'         => 'Le SKU est requis',
            'sku.unique'           => 'Ce SKU est déjà utilisé',
            'price.required'       => 'Le prix est requis',
            'price.numeric'        => 'Le prix doit être un nombre',
            'price.min'            => 'Le prix doit être positif',
            'quantity.required'    => 'La quantité est requise',
            'quantity.integer'     => 'La quantité doit être un entier',
            'quantity.min'         => 'La quantité doit être positive',
            'seuil_alert.required' => "Le seuil d'alerte est requis",
            'seuil_alert.integer'  => "Le seuil d'alerte doit être un entier",
            'seuil_alert.min'      => "Le seuil d'alerte doit être positif",
            'category_id.required' => 'La catégorie est requise',
            'category_id.exists'   => "La catégorie n'existe pas",
        ];
    }
}
