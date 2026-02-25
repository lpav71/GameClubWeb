<?php

namespace App\Services;

use App\Repositories\RegistrationRepository;
use Illuminate\Support\Facades\Gate;

class RegistrationService
{
    /**
     * @var RegistrationRepository
     */
    protected RegistrationRepository $repository;

    /**
     * RegistrationService constructor.
     *
     * @param RegistrationRepository $repository
     */
    public function __construct(RegistrationRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Зарегистрировать пользователя
     *
     * @param array $data
     * @param int $idUserSetting
     * @param int $clubId
     * @return int
     */
    public function register(array $data, int $idUserSetting, int $clubId): int
    {
        // Gate::authorize('create', [\App\Models\User::class, $clubId]);

        $data['password'] = bcrypt($data['pass1']);

        return $this->repository->register($data, $idUserSetting);
    }

    /**
     * Проверить email
     *
     * @param string $email
     * @return bool
     */
    public function emailExists(string $email): bool
    {
        return $this->repository->emailExists($email);
    }
}
