<?php

namespace App\Services;

use App\Repositories\SendToAdminRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class SendToAdminService
{
    /**
     * @var SendToAdminRepository
     */
    protected SendToAdminRepository $repository;

    /**
     * SendToAdminService constructor.
     *
     * @param SendToAdminRepository $repository
     */
    public function __construct(SendToAdminRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить сообщения
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getMessages(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Club::class, $clubId]);

        return $this->repository->getMessages($clubId);
    }
}
