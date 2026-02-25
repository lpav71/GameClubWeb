<?php

namespace App\Services;

use App\Models\Store;
use App\Models\StoreCreate;
use App\Repositories\ShopRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ShopService extends BaseService
{
    /**
     * @var ShopRepository
     */
    protected ShopRepository $repository;

    /**
     * ShopService constructor.
     *
     * @param ShopRepository $repository
     */
    public function __construct(ShopRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * {@inheritDoc}
     */
    public function all(): Collection
    {
        return $this->repository->all();
    }

    /**
     * {@inheritDoc}
     */
    public function find(int $id): ?Store
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Store
    {
        return $this->repository->create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Получить все товары клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return array
     */
    public function getAllForClub(int $clubId, int $userId): array
    {
        // Gate::authorize('viewAny', [Store::class, $clubId]);

        $store = $this->repository->getAllForClub($clubId);
        $productTypes = $this->repository->getProductTypes($clubId);

        return [$store, $productTypes];
    }

    /**
     * Найти товары
     *
     * @param string $searchText
     * @param int $clubId
     * @return Collection
     */
    public function search(string $searchText, int $clubId): Collection
    {
        // Gate::authorize('viewAny', [Store::class, $clubId]);

        return $this->repository->search($searchText, $clubId);
    }

    /**
     * Добавить или редактировать товар
     *
     * @param array $data
     * @return Store
     */
    public function addOrEdit(array $data): Store
    {
        $clubId = $data['club_id'];
        $userId = $data['admin_id'];

        // Gate::authorize($data['storeid'] ? 'update' : 'create', [Store::class, $clubId]);

        if (empty($data['storeid'])) {
            return $this->repository->create($data);
        }

        $store = $this->repository->getByIdAndClub($data['storeid'], $clubId);

        if (!$store) {
            throw new \Exception('Товар не найден');
        }

        // Gate::authorize('update', $store);

        $store->update($data);
        return $store;
    }

    /**
     * Добавить товар на склад
     *
     * @param array $data
     * @return bool
     */
    public function addToWarehouse(array $data): bool
    {
        $storeId = $data['store_id'];
        $product = (object) $data['product'];

        $result = $this->repository->updateQuantity($storeId, $product->qty);

        if ($result) {
            StoreCreate::create([
                'num' => $product->qty,
                'doc' => $product->doc,
                'dt_create' => $product->date,
                'description' => $product->provider,
                'club_id' => $data['club_id'],
                'admin_id' => $data['user_id'],
                'store_id' => $storeId,
            ]);
        }

        return $result;
    }

    /**
     * Создать запись о списании товара
     *
     * @param array $data
     * @return bool
     */
    public function createStoreOut(array $data): bool
    {
        $result = DB::table('store_out')->insert([
            'store_id' => $data['position'],
            'num' => $data['num'],
            'description' => $data['description'],
            'admin' => $data['user_id'],
            'club_id' => $data['club_id'],
            'store_operation_type_id' => $data['type_id'],
        ]);

        return (bool) $result;
    }

    /**
     * Получить типы операций склада
     *
     * @return Collection
     */
    public function getOperationTypes(): Collection
    {
        return $this->repository->getOperationTypes();
    }
}
