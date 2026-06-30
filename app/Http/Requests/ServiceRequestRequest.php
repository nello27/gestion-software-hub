<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
class ServiceRequestRequest extends FormRequest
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
            'service_id' => ['required', 'integer', 'exists:services,id'],
            // Si el usuario está logueado, estos campos no se validan obligatorios (porque los tomas de la sesión)
            // Si es invitado, ¡SÍ son obligatorios! name y email deben ser requeridos para invitados, pero no para usuarios autenticados
            'name' => Auth::check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email' => Auth::check() ? 'nullable|email|max:255' : 'required|email|max:255',
            'phone'      => ['nullable', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'message'    => ['required', 'string', 'max:2000'],
            // Cambio aquí: Sintaxis de array e inyección de regla 'Rule' opcional si se quiere escalar
            'status'     => ['required', 'string', 'in:Pendiente,Aceptada,En proceso,Finalizada'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Debe ingresar un correo válido.',
            'phone.regex' => 'Debe ingresar un télefono válido.',
            'service_id.exists' => 'El servicio seleccionado no es válido.',
            'message'    => 'Por favor ingrese su Mensaje.',
            'status' => 'Por favor ingrese el estado de la solicitud.',

        ];
    }
}
