<?php

/*
 * Multi-tenant helpers. One codebase serves several domains, each with its
 * own database (switched in AppServiceProvider::register()). Anything kept on
 * disk per tenant must be namespaced by tenant_key() so tenants never see,
 * overwrite or delete each other's files.
 */

if (! function_exists('tenant_key')) {
    /**
     * Folder-safe identifier of the current tenant: the name of the active
     * database, which is unique per tenant and is already switched by the
     * time any controller or command runs.
     */
    function tenant_key(): string
    {
        $connection = config('database.default');
        $database = (string) config("database.connections.{$connection}.database", '');
        $key = preg_replace('/[^A-Za-z0-9_-]/', '_', $database);

        return $key !== '' ? $key : 'default';
    }
}

if (! function_exists('tenant_backup_path')) {
    /**
     * Per-tenant database backup folder (outside the public disk, so the
     * dumps are never reachable through /storage). Created on demand.
     */
    function tenant_backup_path(string $file = ''): string
    {
        $dir = storage_path('app'.DIRECTORY_SEPARATOR.'backups'.DIRECTORY_SEPARATOR.tenant_key());

        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        return $file === '' ? $dir : $dir.DIRECTORY_SEPARATOR.basename($file);
    }
}
