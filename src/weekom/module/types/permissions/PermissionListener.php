<?php

declare(strict_types=1);

namespace weekom\module\types\permissions;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;

final class PermissionListener implements Listener
{
    public function __construct(
        private PermissionManager $permissionManager
    ) {}

    public function onJoin(PlayerJoinEvent $event): void
    {
        $this->permissionManager->applyPlayerPermissions($event->getPlayer());
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $this->permissionManager->removeAttachment($event->getPlayer());
    }
}
