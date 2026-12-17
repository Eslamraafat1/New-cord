<?php

namespace App\Repositories\Categories;

use App\Enums\GeneralEnums;
use App\Models\Category;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoriesRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Category Repositories constructor.
     *
     * @param Category $model
     */
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    /**
     * List model.
     *
     * @return mixed
     */
    public function list()
{
    return $this->model->orderBy('id', 'asc')->get();
}

    /**
     * Get model.
     *
     * @param int $perPage
     * @return Collection
     */
    public function get(int $perPage = GeneralEnums::perPage): LengthAwarePaginator
    {
        return $this->model->orderBy('id', 'desc')->paginate($perPage);
    }

    /**
     * Get N gallery groups.
     *
     * @param int $count
     * @return mixed
     */
    public function getN(int $count = 4)
    {
        return $this->model->orderBy('id', 'desc')->with('media')->take($count)->get();
    }

    /**
     * Get specification model by key.
     *
     * @param int $key
     * @return Model
     */
    public function find(int $key): Model
    {
        return $this->model->where('id', $key)->first();
    }

    /**
     * Create new model.
     *
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool
    {
        try {

            $category = $this->model->create($data);

            if (isset($data['image'])) {
                $category->addMedia($data['image'])->toMediaCollection('category_image');
            }

        } catch (\Exception $e){

            return false;
        }

        return true;
    }

    /**
     * Update model.
     *
     * @param Model $model
     * @param array $payload
     *
     * @return bool
     */
    public function update(Model $model, array $payload): bool
    {
        try {
            # update model.
            $model->update($payload);

            if (isset($payload['image'])) {

                $model->clearMediaCollection('category_image');

                $model->addMedia($payload['image'])->toMediaCollection('category_image');
            }

        } catch (\Exception $e){

            return false;

        }

        return true;
    }

    /**
     * Delete model.
     *
     * @param Model $model
     *
     * @return bool
     */
    public function delete(Model $model): bool
    {
        try {

            $model->clearMediaCollection('category_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
