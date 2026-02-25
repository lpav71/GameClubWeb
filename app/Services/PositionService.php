<?php

namespace App\Services;

use App\Models\UserSetting;
use App\Repositories\PositionRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

class PositionService
{
    /**
     * @var PositionRepository
     */
    protected PositionRepository $repository;

    /**
     * PositionService constructor.
     *
     * @param PositionRepository $repository
     */
    public function __construct(PositionRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Получить позиции клуба
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getPositions(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\Position::class, $clubId]);

        return $this->repository->getForClub($clubId);
    }

    /**
     * Получить пользователей с позициями
     *
     * @param int $clubId
     * @param int $userId
     * @return Collection
     */
    public function getUsersWithPositions(int $clubId, int $userId): Collection
    {
        // Gate::authorize('viewAny', [\App\Models\User::class, $clubId]);

        return $this->repository->getUsersWithPositions($clubId);
    }

    /**
     * Отправить приглашение
     *
     * @param array $data
     * @param int $clubId
     * @return array
     */
    public function sendInvitation(array $data, int $clubId): array
    {
        // Gate::authorize('create', [\App\Models\UserSetting::class, $clubId]);

        $data['club_id'] = $clubId;

        $userSetting = $this->repository->saveInvitation($data);

        $url = URL::temporarySignedRoute(
            'registration',
            now()->addMinutes(60),
            ['idUserSetting' => $userSetting->id, 'email' => $data['email']]
        );

        $body = [
            'cmd' => 'sendmail',
            'email' => $data['email'],
            'link' => $url,
        ];

        $bodyJson = json_encode($body);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'http://45.135.165.89:8082',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $bodyJson,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return [
            'status' => 'OK',
            'response' => $response,
        ];
    }
}
