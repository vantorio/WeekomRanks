<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use weekom\module\misc\KnownModuleNames;
use weekom\module\Module;
use weekom\module\types\ranks\commands\RankCommand;

final class RankModule extends Module
{
    private RankService $rankService;
    private RankListener $listener;

    public function getName(): string
    {
        return KnownModuleNames::RANK_MODULE;
    }

    public function onEnable(): void
    {
        $rankRepo = new RankRepository();
        $dataRepo = new PlayerDataRepository();
        $this->rankService = new RankService($rankRepo, $dataRepo);
        $this->listener = new RankListener($this->rankService);
        $this->registerListener($this->listener);
        $this->registerCommand(new RankCommand());
    }

    public function onDisable(): void
    {
        $this->rankService->flushAll();
    }

    public function getRankService(): RankService
    {
        return $this->rankService;
    }

    public function getListener(): RankListener
    {
        return $this->listener;
    }
}
