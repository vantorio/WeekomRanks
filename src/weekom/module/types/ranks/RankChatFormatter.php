<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use pocketmine\player\chat\ChatFormatter;
use pocketmine\utils\TextFormat;
use weekom\module\misc\ColorUtils;

final class RankChatFormatter implements ChatFormatter
{
    public function __construct(
        private Rank   $rank,
        private string $customColor = ""
    ) {}

    public function format(string $username, string $message): string
    {
        $color = $this->customColor !== "" ? $this->customColor : $this->rank->getColor();
        $format = $this->rank->getChatFormat();
        $format = str_replace("{player}", $username, $format);
        $format = str_replace("{msg}", $message, $format);
        $format = str_replace("{display_name}", $this->rank->getDisplayName(), $format);
        $format = str_replace("{color}", "&" . $color, $format);
        $format = str_replace("{lc}", "&" . ColorUtils::getLighter($color), $format);

        return TextFormat::colorize("&r" . $format);
    }
}
