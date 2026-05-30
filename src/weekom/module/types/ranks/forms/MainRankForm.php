<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\ranks\RankService;

final class MainRankForm implements Form
{
    public function jsonSerialize(): array
    {
        return [
            "type" => "form",
            "title" => "Rank System",
            "content" => "",
            "buttons" => [
                ["text" => "Edit Ranks"],
                ["text" => "Create Rank"],
                ["text" => "Set Player Rank"],
                ["text" => "View Players by Rank"]
            ]
        ];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) return;

        switch ((int) $data) {
            case 0:
                $player->sendForm(new RankListForm());
                break;
            case 1:
                $player->sendForm(new CreateRankForm());
                break;
            case 2:
                $player->sendForm(new SetPlayerRankForm());
                break;
            case 3:
                $this->getRankService()->getAllPlayerRanks(
                    function (array $list) use ($player): void {
                        $player->sendForm(new PlayerListForm($list));
                    }
                );
                break;
        }
    }

    private function getRankService(): RankService
    {
        $m = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        return $m instanceof RankModule ? $m->getRankService() : throw new \RuntimeException("RankModule not available");
    }
}
