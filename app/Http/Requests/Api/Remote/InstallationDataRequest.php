<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Remote;

use Illuminate\Foundation\Http\FormRequest;
use IbisPanel\Actions\Servers\RecordServerInstallResult;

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
