<?php

namespace App\Repositories\Offers;

use App\Enums\GeneralEnums;
use App\Models\OfferProduct;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class OfferProductsRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Offer Repositories constructor.
     *
     * @param OfferProduct $model
     */
    public function __construct(OfferProduct $model)
    {
        parent::__construct($model);
    }

    /**
     * List model.
     *
     * @param array $data
     * @param int $perPage
     *
     * @return mixed
     */
    public function list(array $data = [], int $perPage = GeneralEnums::perPage)
    {
        $query = $this->model->query();

        if( isset($data['offer_id']) )
            $query->where('offer_id', $data['offer_id']);

        return $query->orderBy('id', 'desc')->with('media')->paginate($perPage);
    }

    /**
     * Get model.
     *
     * @param array $data
     * @param int $perPage
     *
     * @return Collection
     */
    public function get(array $data = [], int $perPage = GeneralEnums::perPage)
    {
        $query = $this->model->query();

        if( isset($data['offer_id']) )
            $query->where('offer_id', $data['offer_id']);

        return $query->orderBy('id', 'desc')->with('media', 'offer')->paginate($perPage);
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
                $offer->addMedia($data['image'])->toMediaCollection('offer_product_image');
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

                $model->clearMediaCollection('offer_product_image');

                $model->addMedia($data['image'])->toMediaCollection('offer_product_image');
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

            $model->clearMediaCollection('offer_product_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
