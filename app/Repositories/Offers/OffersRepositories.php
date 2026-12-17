<?php

namespace App\Repositories\Offers;

use App\Enums\GeneralEnums;
use App\Models\Offer;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class OffersRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Offer Repositories constructor.
     *
     * @param Offer $model
     */
    public function __construct(Offer $model)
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
        return $this->model->orderBy('id', 'desc')->with('media')->get();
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

            $offer = $this->model->create($data);

            if (isset($data['image'])) {
                $offer->addMedia($data['image'])->toMediaCollection('offer_image');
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
     * @param array $data
     *
     * @return bool
     */
    public function update(Model $model, array $data): bool
    {
        try {
            # update model.
            $model->update($data);

            if (isset($data['image'])) {

                $model->clearMediaCollection('offer_image');

                $model->addMedia($data['image'])->toMediaCollection('offer_image');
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

            $model->clearMediaCollection('offer_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
