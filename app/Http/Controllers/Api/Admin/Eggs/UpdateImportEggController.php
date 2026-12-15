<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Eggs;

use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Subgroup;
use IbisPanel\Contracts\Eggs\UpdatesEggsFromImports;
use IbisPanel\Extensions\Scribe\Attributes\ResponseFromResource;
use IbisPanel\Facades\Activity;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Http\Requests\Api\Admin\Eggs\UpdateImportEggRequest;
use IbisPanel\Http\Resources\Api\Admin\EggResource;
use IbisPanel\Models\Egg;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Egg Sharing', 'Export, import, and update eggs from share files.')]
class UpdateImportEggController extends AdminApiController
{
    /**
     * Import updates into existing egg.
     */
    #[Endpoint('Update egg from import', 'Updates an existing egg from an uploaded egg share JSON file.')]
    #[ResponseFromResource(EggResource::class, Egg::class, description: 'Egg updated from import.', resourceKey: 'egg')]
    public function __invoke(UpdateImportEggRequest $request, UpdatesEggsFromImports $updater, Egg $egg): EggResource
    {
        $egg = $updater->update($egg, $request->file('import_file'));

        Activity::event('admin:egg.update-import')
            ->subject($egg)
            ->property('name', $egg->name)
            ->log();

        return EggResource::make($egg);
    }
}
