<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\player\Player;

final class RankListener implements Listener
{
    public function __construct(
        private RankService $rankService
    ) {}

    public function onJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();

        $this->rankService->loadPlayerRank($player, function (Player $player): void {
            $this->rankService->checkTempRank($player, function (Player $player): void {
                $this->rankService->loadPlayerColor($player, function (Player $player): void {
                    $this->rankService->applyNametag($player);
                });
            });
        });
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();
        $this->rankService->savePlayerRank($player);
        $this->rankService->savePlayerColor($player);
    }

    public function onChat(PlayerChatEvent $event): void
    {
        $player = $event->getPlayer();
        $rank = $this->rankService->getPlayerRank($player);
        $color = $this->rankService->getEffectiveColor($player);
        $event->setFormatter(new RankChatFormatter($rank, $color));
    }
}
