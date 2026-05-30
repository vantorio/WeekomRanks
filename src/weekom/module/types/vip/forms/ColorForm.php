<?php

declare(strict_types=1);

namespace weekom\module\types\vip\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\misc\ColorUtils;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\ranks\RankModule;
use function array_keys;

final class ColorForm implements Form
{
    public function jsonSerialize(): array
    {
        $buttons = [];

        foreach (ColorUtils::getAll() as $code => $name) {
            $display = TextFormat::colorize("&" . $code . $name);
            $buttons[] = ["text" => $display];
        }

        return [
            "type" => "form",
            "title" => TextFormat::BOLD . "VIP Color Selector",
            "content" => "",
            "buttons" => $buttons
        ];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) {
            return;
        }

        $index = (int)$data;
        $codes = array_keys(ColorUtils::getAll());
        $code = isset($codes[$index]) ? (string)$codes[$index] : null;

        if ($code === null) {
            return;
        }

        $rankModule = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        if (!$rankModule instanceof RankModule) {
            return;
        }

        $service = $rankModule->getRankService();
        $service->setPlayerColor($player, $code);
        $service->applyNametag($player);

        $player->sendMessage(TextFormat::GREEN . "Color saved! " . TextFormat::colorize("&" . $code . ColorUtils::getName($code)));
    }
}
