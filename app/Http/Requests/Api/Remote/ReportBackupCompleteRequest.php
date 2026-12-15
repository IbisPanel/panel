<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Remote;

use IbisPanel\Actions\Backups\CompleteBackup;
use IbisPanel\Http\Requests\Api\ApiRequest;

class ReportBackupCompleteRequest extends ApiRequest
{
    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return CompleteBackup::rules();
    }
}
