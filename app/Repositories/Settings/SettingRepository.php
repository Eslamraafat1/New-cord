<?php


namespace App\Repositories\Settings;


use App\Models\Setting;
use App\Repositories\Repository;
use App\Repositories\SettingsRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SettingRepository extends Repository implements SettingsRepositoryInterface
{
    /**
     * SettingRepository constructor.
     *
     * @param Setting $model
     */
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    /**
     * Get setting.
     *
     * @return mixed
     */
    public function get()
    {
        return $this->model->get();
    }

    /**
     * List setting data.
     *
     * @return array
     */
    public function list(): array
    {
        $settings = $this->model->get()->pluck('value', 'key')->toArray();

        // Decode JSON values for each setting to support multi-language
        foreach ($settings as $key => $value) {
            $settings[$key] = json_decode($value, true);
        }

        return $settings;
    }

    /**
     * Save setting data.
     *
     * @param array $payload
     * @return Model
     */
    public function store(array $payload): Model
    {
        $setting = new Setting();

        foreach ($payload as $key => $data) {
            $setting->updateOrCreate(['key' => $key], ['value' => json_encode($data)]);
        }

        return $setting;
    }


    /**
     * Delete all settings.
     *
     * @return bool|void
     */
    public function destroy()
    {
        # get all settings.
        $settings = $this->model->get();

        foreach ($settings as $setting){
            $setting->delete();
        }
    }

    /**
     * Save images.
     *
     * @param $images
     * @param array $imagesName
     * @return array
     */
    public function saveImages($images, $imagesName = []): array
    {
        foreach($images as $key => $image) {
            $path = $image->store('public/settings');
            $imagesName[$key] = Storage::url($path);
        }
    
        return $imagesName;
    }
}
