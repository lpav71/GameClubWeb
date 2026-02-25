<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseService
{
    /**
     * Получить все записи
     *
     * @return Collection
     */
    abstract public function all(): Collection;

    /**
     * Найти запись по ID
     *
     * @param int $id
     * @return Model|null
     */
    abstract public function find(int $id): ?Model;

    /**
     * Создать новую запись
     *
     * @param array $data
     * @return Model
     */
    abstract public function create(array $data): Model;

    /**
     * Обновить запись
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    abstract public function update(int $id, array $data): bool;

    /**
     * Удалить запись
     *
     * @param int $id
     * @return bool
     */
    abstract public function delete(int $id): bool;
}
