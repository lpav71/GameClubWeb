<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Support\Facades\DB;

class RegistrationRepository
{
    /**
     * Зарегистрировать пользователя
     *
     * @param array $data
     * @param int $idUserSetting
     * @return int
     */
    public function register(array $data, int $idUserSetting): int
    {
        $id = DB::table('users')->insertGetId([
            'email' => $data['email'],
            'club_id' => $data['club_id'],
            'name' => $data['login'],
            'phone' => $data['phone'],
            'surname' => $data['lastName'],
            'name_auth' => $data['firstName'],
            'middle_name' => $data['middleName'],
            'password' => $data['password'],
            'birthday' => $data['birthDate'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userSetting = UserSetting::find($idUserSetting);
        if ($userSetting) {
            $userSetting->user_id = $id;
            $userSetting->activation = true;
            $userSetting->save();
        }

        return $id;
    }

    /**
     * Проверить email
     *
     * @param string $email
     * @return bool
     */
    public function emailExists(string $email): bool
    {
        return User::where('email', $email)->exists();
    }
}
