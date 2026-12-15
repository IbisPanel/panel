<?php

declare(strict_types=1);

namespace IbisPanel\Contracts\Eggs;

use IbisPanel\Data\EggImportData;
use IbisPanel\Exceptions\Service\InvalidFileUploadException;
use IbisPanel\Models\Egg;
use Illuminate\Http\UploadedFile;
use Throwable;

interface ImportsEggs
{
    /** @throws InvalidFileUploadException|Throwable */
    public function import(UploadedFile $file): Egg;

    public function importParsed(EggImportData $parsed): Egg;
}
