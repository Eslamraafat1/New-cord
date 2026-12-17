<?php

namespace App\Repositories\Certifications;

use App\Enums\GeneralEnums;
use App\Models\Certification;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class CertificationsRepositories extends Repository implements EloquentRepositoryInterface
{
    /**
     * Certification Repositories constructor.
     *
     * @param Certification $model
     */
    public function __construct(Certification $model)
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
        return $this->model->orderBy('id', 'desc')->with('media')->paginate($perPage);
    }

    /**
     * Get N certification groups.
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

            $certification = $this->model->create($data);

            if (isset($data['image'])) {
                $certification->addMedia($data['image'])->toMediaCollection('certification_image');
            }

            if (isset($data['file'])) {
                $certification->addMedia($data['file'])->toMediaCollection('certification_file');
            }

        } catch (\Exception $e){

            dd($e);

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

                $model->clearMediaCollection('certification_image');

                $model->addMedia($data['image'])->toMediaCollection('certification_image');
            }

            if (isset($data['file'])) {

                $model->clearMediaCollection('certification_file');

                $model->addMedia($data['file'])->toMediaCollection('certification_file');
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

            $model->clearMediaCollection('certification_image');
            $model->clearMediaCollection('certification_file');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
