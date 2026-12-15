<?php

declare(strict_types=1);

namespace IbisPanel\Actions\Themes;

use IbisPanel\Contracts\Themes\ActivatesThemes;
use IbisPanel\Exceptions\Extensions\InvalidExtensionException;
use IbisPanel\Services\Themes\ThemeRepository;

final readonly class ActivateTheme implements ActivatesThemes
{
    public function __construct(private ThemeRepository $themes) {}

    public function activate(string $id): void
    {
        $problem = $this->themes->activationProblem($id);
        throw_if($problem !== null, InvalidExtensionException::class, $problem);

        $this->themes->setActive($id);
    }
}
