<?php

namespace App\Repositories\Partners;

use App\Enums\GeneralEnums;
use App\Models\Partner;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class PartnersRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Partner Repositories constructor.
     *
     * @param Partner $model
     */
    public function __construct(Partner $model)
    {
        parent::__construct($model);
    }

    /**
     * List model.
     *
     * @param array $search_query
     * @param int $perPage
     *
     * @return mixed
     */
    public function list()
    {
        $query = $this->model->query();

        return $query->orderBy('id', 'desc')->with('media')->get();
    }

    /**
     * Get model.
     *
     * @param int $perPage
     * @return Collection
     */
    public function get($perPage = GeneralEnums::perPage)
    {
        return $this->model->orderBy('id', 'desc')->with('media')->paginate($perPage);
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
        $partner = $this->model->create($data);

        if (isset($data['image'])) {
            $partner->addMedia($data['image'])->toMediaCollection('partner_image');
        }

    } catch (\Exception $e) {
        return false;
    }

    return true;
}

    /**
     * Update model.
     *
     * @param Model $model
     * @param array $data
     *
     * @return bool
     */
    public function update(Model $model, array $data): bool
{
    try {
        $model->update($data);

        if (isset($data['image'])) {
            $model->clearMediaCollection('partner_image');
            $model->addMedia($data['image'])->toMediaCollection('partner_image');
        }

    } catch (\Exception $e) {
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

            $model->clearMediaCollection('partner_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
