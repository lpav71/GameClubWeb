<?php

namespace App\Http\Requests;

class CloseShiftRequest extends BaseFormRequest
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
            'shift' => 'required|string|max:50',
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
            'shift.required' => 'Необходимо указать смену',
            'apikey.required' => 'Необходимо указать API-ключ',
        ];
    }
}
