<?php

declare(strict_types=1);

namespace weekom\module\types\vip;

use weekom\module\misc\KnownModuleNames;
use weekom\module\Module;
use weekom\module\types\vip\commands\VipCommand;

final class VipModule extends Module
{
    public function getName(): string
    {
        return KnownModuleNames::VIP_MODULE;
    }

    public function onEnable(): void
    {
        $this->registerCommand(new VipCommand());
    }

    public function onDisable(): void
    {
    }
}
