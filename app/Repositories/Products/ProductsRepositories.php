<?php

namespace App\Repositories\Products;

use App\Enums\GeneralEnums;
use App\Models\Product;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class ProductsRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Product Repositories constructor.
     *
     * @param Product $model
     */
    public function __construct(Product $model)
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
    public function list(array $search_query = [], int $perPage = GeneralEnums::perPage)
    {
        $query = $this->model->query();

        if( isset($search_query['category']) )
            $query->where('category_id', $search_query['category']);

        return $query->orderBy('id', 'desc')->with('media')->paginate($perPage);
    }

    /**
     * Get model.
     *
     * @param int $perPage
     * @return Collection
     */
    public function get($perPage = GeneralEnums::perPage)
    {
        return $this->model->orderBy('id', 'desc')->with('media', 'category')->paginate($perPage);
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

            $product = $this->model->create($data);

            if (isset($data['image'])) {
                $product->addMedia($data['image'])->toMediaCollection('product_image');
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

                $model->clearMediaCollection('product_image');

                $model->addMedia($payload['image'])->toMediaCollection('product_image');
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

            $model->clearMediaCollection('product_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
