<?php


namespace App\Repositories\Sliders;


use App\Enums\GeneralEnums;
use App\Models\Slider;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;
use phpDocumentor\Reflection\Types\Collection;

class SlidersRepository extends Repository implements EloquentRepositoryInterface
{
    /**
     * SlidersRepository constructor.
     *
     * @param Slider $model
     */
    public function __construct(Slider $model)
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
        return $this->model->with('media')->orderBy('id', 'desc')->get();
    }

    /**
     * Get model.
     *
     * @param int $perPage
     *
     * @return Collection
     */
    public function get(int $perPage = GeneralEnums::perPage)
    {
        return $this->model->with('media')->orderBy('id', 'desc')->paginate($perPage);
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
            $slider = $this->model->create($data);

            // if( isset($data['image']) )
            //     $slider->addMedia($data['image'])->toMediaCollection('slider_image');

            if( isset($data['background_image']) )
                $slider->addMedia($data['background_image'])->toMediaCollection('slider_background_image');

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
    public function update(Model $model, array $data): bool
    {
        try {

            # update slider.
            $model->update($data);

            // if (isset($data['image'])) {

            //     $model->clearMediaCollection('slider_image');

            //     $model->addMedia($data['image'])->toMediaCollection('slider_image');
            // }

            if (isset($data['background_image'])) {

                $model->clearMediaCollection('slider_background_image');

                $model->addMedia($data['background_image'])->toMediaCollection('slider_background_image');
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
     * @return bool
     */
    public function delete(Model $model): bool
    {
        try {

            // $model->clearMediaCollection('slider_image');
            $model->clearMediaCollection('slider_background_image');

            $model->delete();

        }catch (\Exception $e){

            return false;

        }

        return true;
    }
}
