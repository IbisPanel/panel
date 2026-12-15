<?php

declare(strict_types=1);

namespace IbisPanel\Http\Requests\Api\Remote;

use IbisPanel\Actions\Activity\IngestActivityLogs;
use IbisPanel\Http\Requests\Api\ApiRequest;
use IbisPanel\Models\Node;

class ActivityEventRequest extends ApiRequest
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
        return IngestActivityLogs::rules();
    }

    public function node(): Node
    {
        return RemoteRequestNode::get($this);
    }
}
