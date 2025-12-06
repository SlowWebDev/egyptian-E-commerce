<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|max:255|unique:products,title,' . $this->product->id,
            'category' => 'nullable|string|max:255',
            'description' => 'required',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:12288',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg|max:12288',
            'status' => 'required|in:draft,published',
            'existing_gallery' => 'nullable|array'
        ];
    }
}
