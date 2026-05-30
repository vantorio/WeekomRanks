<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\misc\ColorUtils;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\ranks\Rank;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\ranks\RankService;
use function array_filter;
use function array_map;
use function array_values;
use function explode;
use function implode;
use function trim;

final class EditRankForm implements Form
{
    private string $rankName;

    public function __construct(string $rankName)
    {
        $this->rankName = $rankName;
    }

    public function jsonSerialize(): array
    {
        $rank = $this->getRank();
        $info = implode("\n", [
            "Name: " . $rank->getName(),
            "Display: " . $rank->getDisplayName(),
            "Color: " . ColorUtils::getName($rank->getColor()) . " (&" . $rank->getColor() . ")",
            "Nametag: " . $rank->getNametagFormat(),
            "Chat: " . $rank->getChatFormat(),
            "Permissions: " . (empty($rank->getPermissions()) ? "(none)" : implode(", ", $rank->getPermissions())),
            "Perks: " . (empty($rank->getPerks()) ? "(none)" : implode(", ", $rank->getPerks())),
        ]);

        return [
            "type" => "custom_form",
            "title" => "Edit: " . $rank->getDisplayName(),
            "content" => [
                ["type" => "label", "text" => $info . "\n\n" . TextFormat::DARK_GRAY . "Edit fields below:"],
                ["type" => "input", "text" => "Display Name", "default" => $rank->getDisplayName()],
                ["type" => "input", "text" => "Color (code)", "default" => $rank->getColor(), "placeholder" => "0-9, a-f"],
                ["type" => "input", "text" => "Nametag Format", "default" => $rank->getNametagFormat()],
                ["type" => "input", "text" => "Chat Format", "default" => $rank->getChatFormat()],
                ["type" => "input", "text" => "Permissions (comma-separated)", "default" => implode(", ", $rank->getPermissions())],
                ["type" => "input", "text" => "Perks (comma-separated)", "default" => implode(", ", $rank->getPerks())],
                ["type" => "toggle", "text" => "Delete this rank", "default" => false],
            ]
        ];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) { $player->sendForm(new RankListForm()); return; }

        $rs = $this->getRankService();
        $delete = (bool) ($data[7] ?? false);

        if ($delete) {
            if ($rs->deleteRank($this->rankName)) {
                $player->sendMessage(TextFormat::colorize(" &8»&r&a Rank deleted."));
            } else {
                $player->sendMessage(TextFormat::colorize(" &8»&r&c Cannot delete default or non-existent rank."));
            }
            $player->sendForm(new RankListForm());
            return;
        }

        $old = $this->getRank();
        $display = trim($data[1] ?? $old->getDisplayName());
        $color = trim($data[2] ?? $old->getColor());
        $nametag = $data[3] ?? $old->getNametagFormat();
        $chat = $data[4] ?? $old->getChatFormat();
        $perms = array_map("trim", explode(",", $data[5] ?? ""));
        $perks = array_map("trim", explode(",", $data[6] ?? ""));

        $rs->saveRank(new Rank(
            $old->getName(), $display, $nametag, $chat, $color,
            array_values(array_filter($perms)),
            array_values(array_filter($perks))
        ));

        $player->sendMessage(TextFormat::colorize(" &8»&r&a Rank updated."));
        $player->sendForm(new RankListForm());
    }

    private function getRank(): Rank
    {
        $rank = $this->getRankService()->getRank($this->rankName);
        return $rank ?? throw new \RuntimeException("Rank not found");
    }

    private function getRankService(): RankService
    {
        $m = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        return $m instanceof RankModule ? $m->getRankService() : throw new \RuntimeException("RankModule not available");
    }
}
