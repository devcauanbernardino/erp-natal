<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CartaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'crianca_id' => 'required|exists:criancas,id',
            'brinquedo' => 'required|string|max:255',
            'ano' => 'required|integer|min:1900|max:' . date('Y'),
            'mensagem' => 'nullable|string|max:2000',
        ];
    }

    public function attributes(): array
    {
        return [
            'crianca_id' => 'criança',
            'brinquedo' => 'brinquedo',
            'ano' => 'ano',
            'mensagem' => 'mensagem',
        ];
    }
}
