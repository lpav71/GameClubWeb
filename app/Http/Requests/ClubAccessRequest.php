<?php

namespace App\Http\Requests;

class ClubAccessRequest extends BaseFormRequest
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
            'user_id' => 'required|integer|exists:users,id',
        ];
    }

    /**
     * Проверка прав доступа
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Пользователь может запрашивать данные только своего клуба
        return $this->user()->club_id == $this->club_id;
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
            'user_id.required' => 'Необходимо указать ID пользователя',
        ];
    }
}
