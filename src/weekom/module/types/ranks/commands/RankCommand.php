<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\types\ranks\forms\MainRankForm;

final class RankCommand extends Command
{
    public function __construct()
    {
        parent::__construct("rank", "Open the rank management menu", "/rank");
        $this->setPermission("weekom.permission.rank");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        if (!$sender instanceof Player) {
            $sender->sendMessage(TextFormat::RED . "In-game only.");
            return;
        }
        $sender->sendForm(new MainRankForm());
    }
}
