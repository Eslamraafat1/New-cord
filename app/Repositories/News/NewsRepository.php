<?php

namespace App\Repositories\News;

use App\Models\News;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;

class NewsRepository extends Repository implements EloquentRepositoryInterface
{
    public function __construct(News $model)
    {
        parent::__construct($model);
    }

    public function find(int $id): Model
    {
        return $this->model->with('category')->findOrFail($id);
    }

    public function get($perPage = 10)
    {
        return $this->model->where('is_published', 1)->orderBy('id', 'desc')->with('category')->paginate($perPage);
    }

    public function create(array $data): bool
    {
        try {
            $news = $this->model->create($data);

            if (isset($data['image'])) {
                $news->addMedia($data['image'])->toMediaCollection('news_image');
            }
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    public function update(Model $model, array $data): bool
    {
        try {
            $model->update($data);

            if (isset($data['image'])) {
                $model->clearMediaCollection('news_image');
                $model->addMedia($data['image'])->toMediaCollection('news_image');
            }
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    public function delete(Model $model): bool
    {
        try {
            $model->clearMediaCollection('news_image');
            $model->delete();
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }
}
