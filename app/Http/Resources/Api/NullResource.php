<?php

declare(strict_types=1);

namespace IbisPanel\Http\Resources\Api;

use IbisPanel\Http\Resources\Api\Includes\IncludedResource;
use IbisPanel\Http\Resources\Api\Includes\IncludeScope;
use Illuminate\Http\Request;

final class NullResource implements IncludedResource
{
    public function resolveIncluded(IncludeScope $scope, Request $request): static
    {
        return $this;
    }

    /**
     * @return array{object: 'null_resource', attributes: null}
     */
    public function jsonSerialize(): array
    {
        return ['object' => 'null_resource', 'attributes' => null];
    }
}
