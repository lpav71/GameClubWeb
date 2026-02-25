<?php

namespace App\Http\Requests;

class MapPositionRequest extends BaseFormRequest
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
            'comp' => 'nullable|integer',
            'pos_x' => 'required|numeric',
            'pos_y' => 'required|numeric',
            'zone' => 'nullable|integer|exists:zone,id',
            'id_comp' => 'nullable|integer',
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
            'pos_x.required' => 'Необходимо указать координату X',
            'pos_y.required' => 'Необходимо указать координату Y',
        ];
    }
}
