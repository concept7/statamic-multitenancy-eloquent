<?php

namespace Concept7\StatamicMultitenancy\Eloquent\AddonSettings;

use Statamic\Contracts\Addons\Settings as AddonSettingsContract;
use Statamic\Eloquent\AddonSettings\AddonSettingsRepository as StatamicAddonSettingsRepository;

class AddonSettingsRepository extends StatamicAddonSettingsRepository
{
    public function find(string $addon): ?AddonSettingsContract
    {
        $model = app('statamic.eloquent.addon_settings.model')::query()
            ->where('addon', $addon)
            ->first();

        if (! $model) {
            return null;
        }

        return AddonSettings::fromModel($model);
    }

    public function save(AddonSettingsContract $settings): bool
    {
        $model = $settings->toModel();

        $result = $model->save();

        $settings->model($model);

        return $result;
    }

    public function delete(AddonSettingsContract $settings): bool
    {
        return $settings->toModel()->delete();
    }

    public static function bindings(): array
    {
        return [
            AddonSettingsContract::class => AddonSettings::class,
        ];
    }
}
