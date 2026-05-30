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

final class RankListForm implements Form
{
    public function jsonSerialize(): array
    {
        $rs = $this->getRankService();
        $buttons = [["text" => "Back"]];

        foreach ($rs->getAllRanks() as $rank) {
            $buttons[] = ["text" => $rank->getDisplayName() . " (" . $rank->getName() . ")"];
        }
        return ["type" => "form", "title" => "Select a Rank to Edit", "content" => "", "buttons" => $buttons];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) return;
        $idx = (int) $data;
        if ($idx === 0) {
            $player->sendForm(new MainRankForm());
            return;
        }

        $ranks = $this->getRankService()->getAllRanks();
        $rank = $ranks[$idx - 1] ?? null;
        if ($rank !== null) {
            $player->sendForm(new EditRankForm($rank->getName()));
        }
    }

    private function getRankService(): RankService
    {
        $m = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        return $m instanceof RankModule ? $m->getRankService() : throw new \RuntimeException("RankModule not available");
    }
}
