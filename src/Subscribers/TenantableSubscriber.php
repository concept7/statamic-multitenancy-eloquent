<?php

namespace Concept7\StatamicMultitenancy\Subscribers;

use Concept7\StatamicMultitenancy\Models\Tenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Events\Dispatcher;
use Statamic\Events\AddonSettingsSaved;
use Statamic\Events\AssetCreated;
use Statamic\Events\CollectionCreated;
use Statamic\Events\CollectionTreeSaved;
use Statamic\Events\FormCreated;
use Statamic\Events\GlobalVariablesCreated;
use Statamic\Events\NavTreeSaved;
use Statamic\Events\SubmissionCreated;
use Statamic\Events\TermCreated;
use Statamic\Events\UserCreated;

class TenantableSubscriber
{
    public function handle(Model $model): void
    {
        $tenant = Tenant::current();

        if (blank($tenant)) {
            return;
        }

        $model->tenants()->syncWithoutDetaching([
            $tenant->getKey(),
        ]);
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(AddonSettingsSaved::class, fn (AddonSettingsSaved $event) => $this->handle($event->settings->toModel()));
        $events->listen(AssetCreated::class, fn (AssetCreated $event) => $this->handle($event->asset->model()));
        $events->listen(CollectionCreated::class, fn (CollectionCreated $event) => $this->handle($event->collection->model()));
        $events->listen(CollectionTreeSaved::class, fn (CollectionTreeSaved $event) => $this->handle($event->tree->model()));
        $events->listen(GlobalVariablesCreated::class, fn (GlobalVariablesCreated $event) => $this->handle($event->variables->model()));
        $events->listen(NavTreeSaved::class, fn (NavTreeSaved $event) => $this->handle($event->tree->model()));
        $events->listen(SubmissionCreated::class, fn (SubmissionCreated $event) => $this->handle($event->submission->toModel()));
        $events->listen(TermCreated::class, fn (TermCreated $event) => $this->handle($event->term->model()));
        $events->listen(FormCreated::class, fn (FormCreated $event) => $this->handle($event->form->model()));
        $events->listen(UserCreated::class, fn (UserCreated $event) => $this->handle($event->user->model()));
    }
}
