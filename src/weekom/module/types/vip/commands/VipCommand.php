<?php

declare(strict_types=1);

namespace weekom\module\types\vip\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\ranks\RankService;
use weekom\module\types\vip\forms\ColorForm;
use function in_array;

final class VipCommand extends Command
{
    public function __construct()
    {
        parent::__construct("vip", "Open the VIP menu", "/vip");
        $this->setPermission("weekom.permission.vip");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        if (!$sender instanceof Player) {
            $sender->sendMessage(TextFormat::RED . "In-game only.");
            return;
        }

        $rankModule = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        if (!$rankModule instanceof RankModule) {
            $sender->sendMessage(TextFormat::RED . "Rank module not available.");
            return;
        }

        $rank = $rankModule->getRankService()->getPlayerRank($sender);

        if (!in_array("color_change", $rank->getPerks(), true)) {
            $sender->sendMessage(TextFormat::RED . "You don't have access to this command.");
            return;
        }

        $sender->sendForm(new ColorForm());
    }
}
