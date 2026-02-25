<?php

namespace App\Repositories;

use App\Models\Map;
use Illuminate\Support\Facades\DB;

class TestRepository
{
    /**
     * Получить статистику загруженности по времени суток
     *
     * @param int $clubId
     * @return array
     */
    public function getDailyStatistics(int $clubId): array
    {
        $currentHour = now()->setTimezone('Europe/Moscow')->hour;
        $timeStart = now()->startOfDay()->addHours($currentHour);
        $timeStop = now()->endOfDay()->addHours($currentHour);

        $bookings = DB::table('booking')
            ->select(DB::raw('COUNT(*) as count'))
            ->where(function ($query) use ($timeStart, $timeStop, $clubId) {
                $query->where('time_start', '<=', $timeStart)
                    ->where('time_stop', '>=', $timeStart)
                    ->where('club_id', $clubId);
            })
            ->orWhere(function ($query) use ($timeStart, $timeStop, $clubId) {
                $query->where('time_start', '>', $timeStart)
                    ->where('time_start', '<', $timeStop)
                    ->where('time_stop', '>', $timeStop)
                    ->where('club_id', $clubId);
            })
            ->orWhere(function ($query) use ($timeStart, $timeStop, $clubId) {
                $query->where('time_start', '<=', $timeStart)
                    ->where('time_stop', '>=', $timeStart)
                    ->where('time_stop', '<=', $timeStop)
                    ->where('club_id', $clubId);
            })
            ->groupBy('map_comp_id')
            ->get();

        $outData = [];
        $count = 0;

        for ($i = 0; $i < $currentHour; $i++) {
            if (isset($bookings[$i])) {
                $count = $bookings[$i]->count;
            }
            $outData[] = $count;
        }

        $computerCount = Map::where('club_id', $clubId)->count();

        $blocks = [
            array_slice($outData, 0, 8),    // 0.00 - 8.00
            array_slice($outData, 8, 4),    // 8.00 - 12.00
            array_slice($outData, 12, 6),   // 12.00 - 18.00
            array_slice($outData, 18, 6),   // 18.00 - 0.00
        ];

        $percentages = [];
        foreach ($blocks as $block) {
            $percent = 0;
            foreach ($block as $b) {
                if ($computerCount > 0) {
                    $percent += ($b / $computerCount * 100);
                }
            }
            $percentages[] = $percent;
        }

        return $percentages;
    }

    /**
     * Получить данные от внешнего API
     *
     * @return array
     */
    public function getAllFromExternalApi(): array
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'http://localhost:3000/api/all',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode(['login' => 'admin222']),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response, true) ?? [];
    }
}
