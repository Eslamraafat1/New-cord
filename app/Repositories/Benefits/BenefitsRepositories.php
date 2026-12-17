<?php

namespace App\Repositories\Benefits;

use App\Enums\GeneralEnums;
use App\Models\Benefit;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class BenefitsRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Product Repositories constructor.
     *
     * @param Benefit $model
     */
    public function __construct(Benefit $model)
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
        return $this->model->orderBy('id', 'desc')->with('media')->get()->chunk(3);
    }

    /**
     * Get model.
     *
     * @param int $perPage
     * @return Collection
     */
    public function get(int $perPage = GeneralEnums::perPage)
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

            $benefit = $this->model->create($data);

            if (isset($data['image'])) {
                $benefit->addMedia($data['image'])->toMediaCollection('benefit_image');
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

                $model->clearMediaCollection('benefit_image');

                $model->addMedia($payload['image'])->toMediaCollection('benefit_image');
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

            $model->clearMediaCollection('benefit_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
