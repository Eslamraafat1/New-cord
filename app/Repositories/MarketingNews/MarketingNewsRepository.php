<?php

namespace App\Repositories\MarketingNews;

use App\Models\MarketingNews;
use App\Repositories\EloquentRepositoryInterface;
use App\Repositories\Repository;
use Illuminate\Database\Eloquent\Model;

class MarketingNewsRepository extends Repository implements EloquentRepositoryInterface
{
    public function __construct(MarketingNews $model)
    {
        parent::__construct($model);
    }

    /**
     * List all marketing news with pagination.
     *
     * @param int $perPage
     * @return mixed
     */
    public function list($perPage = 10)
    {
        return $this->model->orderBy('id', 'desc')->with('category')->paginate($perPage);
    }

    /**
     * Get the latest marketing news.
     *
     * @return mixed
     */
    public function getLatest()
    {
        return $this->model->latest()->with('category')->get();
    }

    /**
     * Find a marketing news item by ID.
     *
     * @param int $id
     * @return Model
     */
    public function find(int $id): Model
    {
        return $this->model->with('category')->findOrFail($id);
    }

    /**
     * Create a new marketing news item.
     *
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool
    {
        try {
            $news = $this->model->create($data);

            if (isset($data['image'])) {
                $news->addMedia($data['image'])->toMediaCollection('marketing_news_images');
            }

        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    /**
     * Update a marketing news item.
     *
     * @param Model $model
     * @param array $data
     * @return bool
     */
    public function update(Model $model, array $data): bool
    {
        try {
            $model->update($data);

            if (isset($data['image'])) {
                $model->clearMediaCollection('marketing_news_images');
                $model->addMedia($data['image'])->toMediaCollection('marketing_news_images');
            }

        } catch (\Exception $e) {
            return false;
        }

        return true;
    }
    public function getN(int $count = 4)
    {
        return $this->model->orderBy('id', 'desc')->with('category')->paginate($count);
    }
    /**
     * Delete a marketing news item.
     *
     * @param Model $model
     * @return bool
     */
    public function delete(Model $model): bool
    {
        try {
            $model->clearMediaCollection('marketing_news_images');
            $model->delete();
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    /**
     * Get all marketing news items.
     *
     * @return mixed
     */
    public function get()
    {
        return $this->model->all();
    }
}
