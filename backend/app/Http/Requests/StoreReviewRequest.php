<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.id' => ['required', 'integer', 'exists:accessibility_criteria,id'],
            'criteria.*.is_present' => ['required', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rating.required' => 'A nota é obrigatória.',
            'rating.integer' => 'A nota deve ser um número inteiro.',
            'rating.min' => 'A nota deve estar entre 1 e 5.',
            'rating.max' => 'A nota deve estar entre 1 e 5.',
            'comment.max' => 'O comentário não pode ter mais de 2000 caracteres.',
            'criteria.required' => 'Selecione pelo menos um critério de acessibilidade.',
            'criteria.array' => 'Os critérios devem ser enviados como uma lista.',
            'criteria.min' => 'Selecione pelo menos um critério de acessibilidade.',
            'criteria.*.id.required' => 'O ID do critério é obrigatório.',
            'criteria.*.id.exists' => 'Critério de acessibilidade inválido.',
            'criteria.*.is_present.required' => 'Informe se o critério está presente.',
            'criteria.*.is_present.boolean' => 'O campo is_present deve ser verdadeiro ou falso.',
        ];
    }
}
