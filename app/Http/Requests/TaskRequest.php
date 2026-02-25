<?php

namespace App\Http\Requests;

class TaskRequest extends BaseFormRequest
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
            'descript_admin' => 'required|string|max:2000',
            'date_public' => 'required|date',
            'days' => 'nullable|integer|min:0|max:365',
            'hours' => 'nullable|integer|min:0|max:720',
            'executor' => 'nullable|integer|exists:users,id',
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
            'descript_admin.required' => 'Необходимо указать описание задачи',
            'date_public.required' => 'Необходимо указать дату публикации',
            'date_public.date' => 'Неверный формат даты',
        ];
    }
}
