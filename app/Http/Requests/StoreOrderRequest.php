<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'governorate' => 'required|string|max:100',
            'address' => 'required|string|max:500',
        ];

        // If it's a direct order (not checkout), add quantity validation
        if ($this->routeIs('orders.store')) {
            $rules['quantity'] = 'required|integer|min:1|max:10';
            $rules['total'] = 'required|integer|min:0';
            $rules['message'] = 'nullable|string|max:1000';
        }

        return $rules;
    }
}
