<?php

declare(strict_types=1);

namespace weekom\module\types\permissions;

use weekom\module\misc\KnownModuleNames;
use weekom\module\Module;

final class PermissionModule extends Module
{
    private PermissionManager $permissionManager;

    public function getName(): string
    {
        return KnownModuleNames::PERMISSION_MODULE;
    }

    public function onEnable(): void
    {
        $this->permissionManager = new PermissionManager();
        $this->registerListener(new PermissionListener($this->permissionManager));
    }

    public function onDisable(): void
    {
    }

    public function getPermissionManager(): PermissionManager
    {
        return $this->permissionManager;
    }
}
