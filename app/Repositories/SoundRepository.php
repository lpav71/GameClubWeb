<?php

namespace App\Repositories;

use App\Models\Club;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SoundRepository
{
    /**
     * Загрузить звуковые файлы
     *
     * @param int $clubId
     * @param array $sounds
     * @return bool
     */
    public function uploadSounds(int $clubId, array $sounds): bool
    {
        $club = Club::find($clubId);

        if (!$club) {
            return false;
        }

        $soundPaths = [];

        for ($i = 1; $i <= 9; $i++) {
            $key = 'sound' . $i;
            if (isset($sounds[$key]) && $sounds[$key] instanceof UploadedFile) {
                $soundPaths[$key] = $sounds[$key]->store('sounds', 'public');
                
                $oldSound = 'sound' . $i;
                if ($club->{$oldSound}) {
                    Storage::disk('public')->delete($club->{$oldSound});
                }
            }
        }

        foreach ($soundPaths as $key => $path) {
            $club->{$key} = $path;
        }

        return $club->save();
    }
}
