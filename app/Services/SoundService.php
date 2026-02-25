<?php

namespace App\Services;

use App\Repositories\SoundRepository;
use Illuminate\Support\Facades\Gate;

class SoundService
{
    /**
     * @var SoundRepository
     */
    protected SoundRepository $repository;

    /**
     * SoundService constructor.
     *
     * @param SoundRepository $repository
     */
    public function __construct(SoundRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Загрузить звуковые файлы
     *
     * @param int $clubId
     * @param array $sounds
     * @param int $userId
     * @return bool
     */
    public function uploadSounds(int $clubId, array $sounds, int $userId): bool
    {
        // Gate::authorize('manage', [\App\Models\Club::class, $clubId]);

        return $this->repository->uploadSounds($clubId, $sounds);
    }
}
