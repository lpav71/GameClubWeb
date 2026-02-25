<?php

namespace App\Http\Requests;

class ShopRequest extends BaseFormRequest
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
            'product' => 'required|string|max:500',
            'price' => 'nullable|numeric|min:0',
            'num' => 'nullable|integer|min:0',
            'barcode' => 'nullable|string|max:100',
            'types' => 'nullable|integer|exists:product_type,id',
            'icon' => 'nullable|string|max:500',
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
            'product.required' => 'Необходимо указать название товара',
            'price.min' => 'Цена должна быть неотрицательной',
            'num.min' => 'Количество должно быть неотрицательным',
        ];
    }
}
