<?php

namespace Src\Interfaces\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Thực tế cần check role landlord
    }

    public function rules(): array
    {
        return [
            'landlord_id' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'address'     => 'required|string',
            'type'        => 'required|string|in:room,apartment,house',
            'images'      => 'required|array|min:1',
            'images.*'    => 'image|mimes:jpg,jpeg,png|max:2048', // Max 2MB per image
        ];
    }
}
