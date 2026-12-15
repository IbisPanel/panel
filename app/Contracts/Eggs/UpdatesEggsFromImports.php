<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Eggs;

use IbisPanel\Exceptions\Service\InvalidFileUploadException;
use IbisPanel\Models\Egg;
use Illuminate\Http\UploadedFile;
use Throwable;

interface UpdatesEggsFromImports
{
    /** @throws InvalidFileUploadException|Throwable */
    public function update(Egg $egg, UploadedFile $file): Egg;
}
