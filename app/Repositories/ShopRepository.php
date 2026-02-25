<?php

namespace App\Repositories;

use App\Models\Store;
use App\Models\ProductType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ShopRepository extends BaseRepository
{
    /**
     * @return Store
     */
    protected function setModel(): Store
    {
        return new Store();
    }

    /**
     * Получить все товары клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getAllForClub(int $clubId): Collection
    {
        return $this->model->newQuery()
            ->select('store.id as storeid', 'store.*')
            ->where('store.club_id', $clubId)
            ->join('product_type', 'store.types', '=', 'product_type.types')
            ->where('product_type.club_id', $clubId)
            ->orderBy('storeid')
            ->get();
    }

    /**
     * Найти товары по поисковому запросу
     *
     * @param string $searchText
     * @param int $clubId
     * @return Collection
     */
    public function search(string $searchText, int $clubId): Collection
    {
        return $this->model->newQuery()
            ->where('club_id', $clubId)
            ->where(function ($query) use ($searchText) {
                $query->where('product', 'ILIKE', "%{$searchText}%")
                    ->orWhere('product_param', 'ILIKE', "%{$searchText}%");
            })
            ->get();
    }

    /**
     * Получить типы продуктов
     *
     * @param int $clubId
     * @return Collection
     */
    public function getProductTypes(int $clubId): Collection
    {
        return ProductType::where('club_id', $clubId)->get();
    }

    /**
     * Получить товар по ID
     *
     * @param int $id
     * @param int $clubId
     * @return Store|null
     */
    public function getByIdAndClub(int $id, int $clubId): ?Store
    {
        return $this->model->newQuery()
            ->where('id', $id)
            ->where('club_id', $clubId)
            ->first();
    }

    /**
     * Обновить количество товара
     *
     * @param int $id
     * @param int $quantity
     * @return bool
     */
    public function updateQuantity(int $id, int $quantity): bool
    {
        $store = $this->find($id);
        if (!$store) {
            return false;
        }
        $store->num += $quantity;
        return $store->save();
    }

    /**
     * Получить типы операций склада
     *
     * @return Collection
     */
    public function getOperationTypes(): Collection
    {
        return DB::table('store_operation_type')->get();
    }
}
