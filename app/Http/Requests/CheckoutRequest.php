<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    /**
     * Cualquier visitante puede intentar completar el checkout: si no está
     * autenticado, su cuenta se crea automáticamente en el controlador.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'shipping_address' => ['required', 'string', 'max:500'],
        ];

        if (! Auth::check()) {
            $rules += [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'phone' => ['nullable', 'string', 'max:30'],
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'shipping_address.required' => 'La dirección de envío es obligatoria.',
            'email.unique' => 'Ya existe una cuenta con este correo. Inicia sesión para continuar.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ];
    }
}
