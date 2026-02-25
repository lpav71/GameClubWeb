<?php

namespace App\Http\Requests;

use App\Enums\ShiftStatus;

class OpenShiftRequest extends BaseFormRequest
{
    /**
     * Правила валидации
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'admin_id' => 'required|integer|exists:users,id',
            'admin_name' => 'required|string|max:255',
            'shift' => 'required|string|max:50',
            'cash_box_serial' => 'nullable|string|max:100',
            'apikey' => 'required|string|exists:club,api_key',
        ];
    }

    /**
     * Сообщения об ошибках
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'admin_id.required' => 'Необходимо указать ID администратора',
            'admin_id.exists' => 'Администратор не найден',
            'apikey.required' => 'Необходимо указать API-ключ',
            'apikey.exists' => 'Неверный API-ключ',
        ];
    }
}
