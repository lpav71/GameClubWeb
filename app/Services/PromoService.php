<?php

namespace App\Services;

use App\Models\Promo;
use App\Repositories\PromoRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class PromoService extends BaseService
{
    /**
     * @var PromoRepository
     */
    protected PromoRepository $repository;

    /**
     * PromoService constructor.
     *
     * @param PromoRepository $repository
     */
    public function __construct(PromoRepository $repository)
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
    public function find(int $id): ?Promo
    {
        return $this->repository->find($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Promo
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
     * Получить все промокоды клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getForClub(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Promo::class, $clubId]);

        return $this->repository->getForClub($clubId);
    }

    /**
     * Сохранить промокод
     *
     * @param array $data
     * @param int $clubId
     * @return Promo
     */
    public function savePromo(array $data, int $clubId): Promo
    {
        // Gate::authorize('create', [Promo::class, $clubId]);

        $data['club_id'] = $clubId;
        $data['status'] = true;

        return $this->repository->create($data);
    }

    /**
     * Найти активный промокод
     *
     * @param int $clubId
     * @param string $promoCode
     * @return object|null
     */
    public function findActive(int $clubId, string $promoCode): ?object
    {
        return $this->repository->findActive($clubId, $promoCode);
    }

    /**
     * Получить детали активаций
     *
     * @param int $promoId
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getActivationDetails(int $promoId, int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [Promo::class, $clubId]);

        return $this->repository->getActivationDetails($promoId, $clubId);
    }
}
