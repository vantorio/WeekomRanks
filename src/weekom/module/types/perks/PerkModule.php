<?php

declare(strict_types=1);

namespace weekom\module\types\perks;

use weekom\module\misc\KnownModuleNames;
use weekom\module\Module;

final class PerkModule extends Module
{
    private PerkManager $perkManager;

    public function getName(): string
    {
        return KnownModuleNames::PERK_MODULE;
    }

    public function onEnable(): void
    {
        $this->perkManager = new PerkManager();
    }

    public function onDisable(): void
    {
    }

    public function getPerkManager(): PerkManager
    {
        return $this->perkManager;
    }
}