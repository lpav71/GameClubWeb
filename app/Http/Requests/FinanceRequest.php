<?php

namespace App\Http\Requests;

class FinanceRequest extends BaseFormRequest
{
    /**
     * Правила валидации
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'club_id' => 'required|integer|exists:club,id',
            'admin_id' => 'required|integer|exists:users,id',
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
            'club_id.required' => 'Необходимо указать ID клуба',
            'admin_id.required' => 'Необходимо указать ID администратора',
        ];
    }
}
