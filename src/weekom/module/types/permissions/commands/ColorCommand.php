<?php

declare(strict_types=1);

namespace weekom\module\types\permissions\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\misc\ColorUtils;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\ranks\RankService;
use function in_array;
use function strlen;
use function strpos;

final class ColorCommand extends Command
{
    public function __construct()
    {
        parent::__construct("color", "Change your chat color", "/color <color>");
        $this->setPermission("weekom.rank.color");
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
            $sender->sendMessage(TextFormat::RED . "You don't have the color perk.");
            return;
        }

        if (empty($args[0])) {
            $sender->sendMessage(TextFormat::YELLOW . "Usage: /color <0-9|a-f|k-o|r>");
            return;
        }

        $code = $args[0];
        $valid = "0123456789abcdefklmnor";
        if (strlen($code) !== 1 || strpos($valid, $code) === false) {
            $sender->sendMessage(TextFormat::RED . "Invalid color code. Use 0-9, a-f, k-o, r.");
            return;
        }

        $service = $rankModule->getRankService();
        $service->setPlayerColor($sender, $code);
        $service->applyNametag($sender);

        $sender->sendMessage(TextFormat::GREEN . "Color saved! " . TextFormat::colorize("&" . $code . ColorUtils::getName($code)));
    }
}
