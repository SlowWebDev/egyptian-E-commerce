<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Auth middleware handles this
    }

    public function rules()
    {
        return [
            'title' => 'required|max:255|unique:products,title',
            'category' => 'nullable|string|max:255',
            'description' => 'required',
            'price' => 'required|integer|min:0',
            'sale_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:12288',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg|max:12288',
            'status' => 'required|in:draft,published'
        ];
    }
}
