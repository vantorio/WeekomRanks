<?php

declare(strict_types=1);

namespace weekom\module\types\permissions;

use pocketmine\permission\PermissionAttachment;
use pocketmine\player\Player;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\perks\PerkModule;
use weekom\module\types\ranks\RankModule;
use weekom\WeekomRankLoader;
use function array_unique;
use function array_merge;
use function strtolower;

final class PermissionManager
{
    /** @var array<string, PermissionAttachment> */
    private array $attachments = [];

    public function applyPlayerPermissions(Player $player): void
    {
        $this->removeAttachment($player);

        $rankModule = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        $perkModule = ModuleManager::getInstance()->getModule(KnownModuleNames::PERK_MODULE);

        if (!$rankModule instanceof RankModule || !$perkModule instanceof PerkModule) {
            return;
        }

        $rank = $rankModule->getRankService()->getPlayerRank($player);
        $attachment = $player->addAttachment(WeekomRankLoader::getInstance());

        $permissions = $rank->getPermissions();
        foreach ($rank->getPerks() as $perkName) {
            $perkPerms = $perkModule->getPerkManager()->getPerkPermissions($perkName);
            $permissions = array_merge($permissions, $perkPerms);
        }

        foreach (array_unique($permissions) as $perm) {
            $attachment->setPermission($perm, true);
        }

        $this->attachments[strtolower($player->getName())] = $attachment;
    }

    public function removeAttachment(Player $player): void
    {
        $name = strtolower($player->getName());
        if (isset($this->attachments[$name])) {
            $player->removeAttachment($this->attachments[$name]);
            unset($this->attachments[$name]);
        }
    }
}
