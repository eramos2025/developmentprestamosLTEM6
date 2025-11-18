<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrestamoRequest extends FormRequest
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
            'cliente_id' => 'required|exists:clientes,id',
            'inversionista_id' => 'required|exists:inversionistas,id',
            'tipo_prestamo_id' => 'required|exists:tipo_prestamos,id',
            'monto_prestamo' => 'required|numeric|min:1|max:9999999999.99',
            'nro_total_cuotas' => 'required|integer|min:1|max:255',
            'fecha_desembolso' => 'required|date|after_or_equal:today',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Debe seleccionar un cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'inversionista_id.required' => 'Debe seleccionar un inversionista.',
            'inversionista_id.exists' => 'El inversionista seleccionado no existe.',
            'tipo_prestamo_id.required' => 'Debe seleccionar un tipo de préstamo.',
            'tipo_prestamo_id.exists' => 'El tipo de préstamo seleccionado no existe.',
            'monto_prestamo.required' => 'El monto del préstamo es obligatorio.',
            'monto_prestamo.numeric' => 'El monto del préstamo debe ser un número.',
            'monto_prestamo.min' => 'El monto del préstamo debe ser mayor a 0.',
            'monto_prestamo.max' => 'El monto del préstamo excede el límite permitido.',
            'nro_total_cuotas.required' => 'El número de cuotas es obligatorio.',
            'nro_total_cuotas.integer' => 'El número de cuotas debe ser un número entero.',
            'nro_total_cuotas.min' => 'Debe haber al menos 1 cuota.',
            'nro_total_cuotas.max' => 'El número de cuotas no puede exceder 255.',
            'fecha_desembolso.required' => 'La fecha de desembolso es obligatoria.',
            'fecha_desembolso.date' => 'La fecha de desembolso no es válida.',
            'fecha_desembolso.after_or_equal' => 'La fecha de desembolso debe ser hoy o posterior.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'cliente_id' => 'cliente',
            'inversionista_id' => 'inversionista',
            'tipo_prestamo_id' => 'tipo de préstamo',
            'monto_prestamo' => 'monto del préstamo',
            'nro_total_cuotas' => 'número de cuotas',
            'fecha_desembolso' => 'fecha de desembolso',
        ];
    }
}
