<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use function date;
use function implode;

final class PlayerListForm implements Form
{
    /** @param array[] $data */
    public function __construct(
        private array $data
    ) {}

    public function jsonSerialize(): array
    {
        $lines = ["Players by rank:\n"];
        foreach ($this->data as $d) {
            $expiry = $d["temp"] ? " (expires: " . date("Y-m-d H:i", (int) $d["expires"]) . ")" : "";
            $lines[] = TextFormat::GRAY . "- " . $d["name"] . TextFormat::WHITE . " -> " . $d["rank"] . $expiry;
        }
        if (empty($this->data)) {
            $lines[] = TextFormat::DARK_GRAY . "No players found.";
        }

        return [
            "type" => "form",
            "title" => "Players by Rank",
            "content" => implode("\n", $lines),
            "buttons" => [
                ["text" => "Back"]
            ]
        ];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        $player->sendForm(new MainRankForm());
    }
}
