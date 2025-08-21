<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                'regex:/^[a-zA-Z\s\-\'\.]+$/'
            ],
            'item_name' => [
                'required',
                'string',
                'max:255',
                'min:2'
            ],
            'price' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999.99',
                'decimal:0,2'
            ],
            'status' => 'sometimes|in:pending,paid,cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Customer name is required',
            'customer_name.regex' => 'Customer name contains invalid characters',
            'customer_name.min' => 'Customer name must be at least 2 characters',

            'item_name.required' => 'Item name is required',
            'item_name.min' => 'Item name must be at least 2 characters',

            'price.required' => 'Price is required',
            'price.min' => 'Price must be greater than 0',
            'price.numeric' => 'Price must be a valid number',
            'price.decimal' => 'Price can have maximum 2 decimal places',
        ];
    }
}
