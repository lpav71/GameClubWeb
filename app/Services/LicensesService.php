<?php

namespace App\Services;

use App\Models\ClubSteamAccount;
use App\Repositories\LicensesRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class LicensesService
{
    /**
     * @var LicensesRepository
     */
    protected LicensesRepository $repository;

    /**
     * LicensesService constructor.
     *
     * @param LicensesRepository $repository
     */
    public function __construct(LicensesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить лицензии
     *
     * @return Collection
     */
    public function getLicenses(): Collection
    {
        return $this->repository->getLicenses();
    }

    /**
     * Сохранить категорию
     *
     * @param array $data
     * @param int $clubId
     * @return ClubSteamAccount
     */
    public function saveCategory(array $data, int $clubId): ClubSteamAccount
    {
        // Gate::authorize('create', [ClubSteamAccount::class, $clubId]);

        $data['club_id'] = $clubId;

        return $this->repository->saveCategory($data);
    }
}
