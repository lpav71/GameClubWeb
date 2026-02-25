<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ExportRepository
{
    /**
     * Экспорт данных в CSV
     *
     * @param Collection $collection
     * @param array $headers
     * @param string $fileName
     * @return string
     */
    public function exportToCsv(Collection $collection, array $headers, string $fileName): string
    {
        $filePath = storage_path("app/csv/{$fileName}");
        $file = fopen($filePath, 'w');

        // UTF-8 BOM
        fputs($file, "\xEF\xBB\xBF");

        fputcsv($file, $headers, ';');

        foreach ($collection as $item) {
            fputcsv($file, (array) $item, ';');
        }

        fclose($file);

        return $fileName;
    }

    /**
     * Получить всех клиентов клуба
     *
     * @param int $clubId
     * @return Collection
     */
    public function getClients(int $clubId): Collection
    {
        return Client::where('club_id', $clubId)->get();
    }

    /**
     * Импортировать клиентов из CSV
     *
     * @param string $filePath
     * @param int $clubId
     * @return int
     */
    public function importClients(string $filePath, int $clubId): int
    {
        $file = fopen($filePath, 'r');
        $count = 0;

        while (($line = fgetcsv($file, 0, ';')) !== false) {
            $id = (int) $line[0];
            $client = Client::where('id', $id)->first();

            if (!$client) {
                $this->createClient($line, $clubId);
                $count++;
            }
        }

        fclose($file);

        return $count;
    }

    /**
     * Создать клиента из данных CSV
     *
     * @param array $line
     * @param int $clubId
     * @return Client
     */
    protected function createClient(array $line, int $clubId): Client
    {
        $groupCreate = !empty($line[24]) ? Carbon::parse($line[24]) : null;

        return Client::create([
            'club_id' => $line[1],
            'login' => $line[2],
            'password' => $line[3],
            'phone' => $line[4],
            'email' => $line[5],
            'icon' => $line[6],
            'amount' => $line[7],
            'bonus' => $line[8],
            'total_time' => $line[9],
            'full_name' => $line[10],
            'status_active' => $line[11] == 1,
            'telegram_id' => $line[12],
            'vk_id' => $line[13],
            'reg_date' => !empty($line[14]) ? Carbon::parse($line[14]) : null,
            'bday' => !empty($line[15]) ? Carbon::parse($line[15]) : null,
            'role' => $line[16],
            'verify' => $line[17] == 1,
            'verify_dt' => !empty($line[18]) ? Carbon::parse($line[18]) : null,
            'name' => $line[19],
            'surname' => $line[20],
            'middle_name' => $line[21],
            'group_id' => $line[22],
            'group_amount' => $line[23],
            'group_create' => $groupCreate,
        ]);
    }
}
