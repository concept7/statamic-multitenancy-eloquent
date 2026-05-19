<?php

namespace Concept7\StatamicMultitenancy\Eloquent\AddonSettings;

use Statamic\Eloquent\AddonSettings\AddonSettings as StatamicAddonSettings;

class AddonSettings extends StatamicAddonSettings
{
    public function toModel()
    {
        if ($this->model) {
            $this->model->settings = array_filter($this->raw());

            return $this->model;
        }

        return parent::toModel();
    }
}
