<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\ranks\Rank;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\ranks\RankService;
use function array_filter;
use function array_map;
use function array_values;
use function explode;
use function trim;

final class CreateRankForm implements Form
{
    public function jsonSerialize(): array
    {
        return [
            "type" => "custom_form",
            "title" => "Create New Rank",
            "content" => [
                ["type" => "input", "text" => "Internal Name (no spaces)", "default" => "", "placeholder" => "e.g. moderator"],
                ["type" => "input", "text" => "Display Name", "default" => "", "placeholder" => "e.g. Moderator"],
                ["type" => "input", "text" => "Color (code)", "default" => "7", "placeholder" => "0-9, a-f"],
                ["type" => "input", "text" => "Nametag Format", "default" => "&8[&{color}{display_name}&8] &r&{lc}{name}", "placeholder" => "Use {name}, {color}, {lc}, {display_name}"],
                ["type" => "input", "text" => "Chat Format", "default" => "&8[&{color}{display_name}&8] &r&{lc}{player} &r&8» &r{msg}", "placeholder" => "Use {player}, {msg}, {color}, {lc}"],
                ["type" => "input", "text" => "Permissions (comma-separated)", "default" => "", "placeholder" => "perm.node.1, perm.node.2"],
                ["type" => "input", "text" => "Perks (comma-separated)", "default" => "", "placeholder" => "color_change"],
            ]
        ];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) { $player->sendForm(new MainRankForm()); return; }

        $rs = $this->getRankService();
        $name = trim($data[0] ?? "");

        if ($name === "" || $rs->getRank($name) !== null) {
            $player->sendMessage(TextFormat::colorize(" &8»&r&c Invalid or duplicate rank name."));
            $player->sendForm(new self());
            return;
        }

        $perms = array_map("trim", explode(",", $data[5] ?? ""));
        $perks = array_map("trim", explode(",", $data[6] ?? ""));

        $rs->saveRank(new Rank(
            $name,
            $data[1] ?? $name,
            $data[3] ?? "&8[&{color}{display_name}&8] &r&{lc}{name}",
            $data[4] ?? "&8[&{color}{display_name}&8] &r&{lc}{player} &r&8» &r{msg}",
            $data[2] ?? "7",
            array_values(array_filter($perms)),
            array_values(array_filter($perks))
        ));

        $player->sendMessage(TextFormat::colorize(" &8»&r&a Rank '$name' created."));
        $player->sendForm(new MainRankForm());
    }

    private function getRankService(): RankService
    {
        $m = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        return $m instanceof RankModule ? $m->getRankService() : throw new \RuntimeException("RankModule not available");
    }
}
