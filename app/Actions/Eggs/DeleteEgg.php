<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Eggs;

use Illuminate\Support\Facades\DB;
use IbisPanel\Contracts\Eggs\DeletesEggs;
use IbisPanel\Exceptions\Service\Egg\HasChildrenException;
use IbisPanel\Exceptions\Service\HasActiveServersException;
use IbisPanel\Models\Egg;

final class DeleteEgg implements DeletesEggs
{
    public function delete(Egg $egg): void
    {
        if ($egg->servers()->exists()) {
            throw new HasActiveServersException(trans('exceptions.egg.delete_has_servers'));
        }

        if ($egg->configuredChildren()->exists()) {
            throw new HasChildrenException(trans('exceptions.egg.has_children'));
        }

        DB::transaction(function () use ($egg): void {
            // Tag attachments are polymorphic, so no foreign key removes them with the egg.
            $egg->tags()->detach();
            $egg->delete();
        });
    }
}
