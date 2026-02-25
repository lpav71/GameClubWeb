<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseRepository
{
    /**
     * @var Model
     */
    protected Model $model;

    /**
     * BaseRepository constructor.
     */
    public function __construct()
    {
        $this->model = $this->setModel();
    }

    /**
     * @return Model
     */
    abstract protected function setModel(): Model;

    /**
     * Получить все записи
     *
     * @param array $columns
     * @return Collection
     */
    public function all(array $columns = ['*']): Collection
    {
        return $this->model->all($columns);
    }

    /**
     * Найти запись по ID
     *
     * @param int $id
     * @param array $columns
     * @return Model|null
     */
    public function find(int $id, array $columns = ['*']): ?Model
    {
        return $this->model->find($id, $columns);
    }

    /**
     * Найти запись или выбросить исключение
     *
     * @param int $id
     * @param array $columns
     * @return Model
     */
    public function findOrFail(int $id, array $columns = ['*']): Model
    {
        return $this->model->findOrFail($id, $columns);
    }

    /**
     * Найти запись по условию
     *
     * @param array $where
     * @param array $columns
     * @return Model|null
     */
    public function findBy(array $where, array $columns = ['*']): ?Model
    {
        return $this->model->where($where)->first($columns);
    }

    /**
     * Найти все записи по условию
     *
     * @param array $where
     * @param array $columns
     * @return Collection
     */
    public function findAllBy(array $where, array $columns = ['*']): Collection
    {
        return $this->model->where($where)->get($columns);
    }

    /**
     * Создать новую запись
     *
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * Обновить запись
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $record = $this->find($id);
        if (!$record) {
            return false;
        }
        return $record->update($data);
    }

    /**
     * Удалить запись
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $record = $this->find($id);
        if (!$record) {
            return false;
        }
        return $record->delete();
    }

    /**
     * Получить количество записей
     *
     * @param array $where
     * @return int
     */
    public function count(array $where = []): int
    {
        $query = $this->model->query();
        if (!empty($where)) {
            $query->where($where);
        }
        return $query->count();
    }
}
