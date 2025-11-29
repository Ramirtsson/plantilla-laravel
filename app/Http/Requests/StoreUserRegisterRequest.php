<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRegisterRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nombre es requerido',
            'name.string' => 'Nombre contiene formato invalido',
            'name.max' => 'Los caracteres del nombre no deben ser mayor a 255',
            'email.required' => 'Email es requerido',
            'email.email' => 'Formato de correo invalido',
            'email.unique' => 'Email ingresado ya esta registrado',
            'password.required' => 'Contraseña es requerida',
            'password.string' => 'Contraseña contiene formato invalido',
            'password.min' => 'Contraseña debe contener al menos 8 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
        ];
    }
}
