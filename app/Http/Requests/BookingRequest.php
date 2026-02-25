<?php

namespace App\Http\Requests;

class BookingRequest extends BaseFormRequest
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
            'user_id' => 'required|integer|exists:clients,id',
            'id_zone' => 'required|integer|exists:zone,id',
            'price_id' => 'required|integer|exists:price,id',
            'map_comp_id' => 'required|integer',
            'time_start' => 'required|date_format:H:i',
            'time_stop' => 'required|date_format:Y-m-d H:i|after:time_start',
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
            'user_id.required' => 'Необходимо указать ID клиента',
            'time_stop.after' => 'Время завершения должно быть позже времени начала',
        ];
    }
}
