# Updating an existing IbisPanel installation

Take a verified private database and volume backup and record the working Git revision. Keep the existing application key, database connection, queue names, Redis prefix, and session configuration. Stop old workers before exchanging releases so work already dispatched by the new code is handled only by new workers. Regenerate Composer autoloading and rebuild frontend assets. Clear compiled configuration, routes, service manifests, and views with `php artisan optimize:clear --except=cache`. Refresh any configured release caches and restart the workers when ready. Older payloads can still resolve the original PHP names through the Composer compatibility loader.

New extensions import `@ibispanel/sdk` and can use `defineIbisPanelExtension`. The original browser import map specifiers and extension factory still resolve to the same runtime for existing bundles. New feature configuration accepts `IBISPANEL_*` environment variables first, with the original values used as fallbacks. Existing Admin API payload keys and persisted settings keep their previous names. Browser theme selections and unsaved file drafts read the old keys when no new value exists.

Use `php artisan ibis:upgrade --url <verified-IbisPanel-archive>` with an archive you verified, or `--skip-download` after placing the intended release files. The command retains `p:upgrade` as an alias. No IbisPanel release feed is configured. The upstream release card is a reference for the base project.

Wings keeps the existing config paths, user, network defaults, Docker compatibility labels and API media type. Review the local node's configuration before deploying a new Wings binary. Keep existing volume mounts and node credentials.
