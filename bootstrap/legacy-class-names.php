<?php

declare(strict_types=1);

// Resolve old class names when reading existing queued jobs, notifications, and
// extension code. Composer loads this before Laravel boots or reads its caches.
return spl_autoload_register(static function (string $legacy): void {
    $prefix = 'Pterodactyl\\';
    if (strncasecmp($legacy, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $suffix = substr($legacy, strlen($prefix));
    $segments = explode('\\', $suffix);
    $name = array_pop($segments);
    $renamed = [
        'PterodactylException' => 'IbisPanelException',
        'PterodactylOpenApiGenerator' => 'IbisPanelOpenApiGenerator',
        'InferPterodactylBodyParameters' => 'InferIbisPanelBodyParameters',
        'InferPterodactylResponses' => 'InferIbisPanelResponses',
        'InferPterodactylUrlParameters' => 'InferIbisPanelUrlParameters',
        'UsePterodactylResponseAttributes' => 'UseIbisPanelResponseAttributes',
        'PterodactylDocumentation' => 'IbisPanelDocumentation',
    ];
    $segments[] = $renamed[$name] ?? $name;
    $current = 'IbisPanel\\'.implode('\\', $segments);

    if (class_exists($current) || interface_exists($current) || trait_exists($current)) {
        class_alias($current, $legacy);
    }
});
