<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Remote;

use IbisPanel\Actions\Servers\RecordServerInstallResult;
use Illuminate\Foundation\Http\FormRequest;

class InstallationDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return ValidationRules
     */
    public function rules(): array
    {
        return RecordServerInstallResult::rules();
    }
}
