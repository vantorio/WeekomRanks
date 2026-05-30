<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use weekom\module\misc\ColorUtils;
use Closure;
use function array_keys;

final class ColorSelectorForm implements Form
{
    /** @var Closure(string): void */
    private Closure $callback;

    /**
     * @param Closure(string): void $callback
     */
    public function __construct(
        private string $title,
        private string $current,
        Closure $callback
    ) {
        $this->callback = $callback;
    }

    public function jsonSerialize(): array
    {
        $buttons = [];
        foreach (ColorUtils::getAll() as $code => $name) {
            $mark = $code === $this->current ? " " : "";
            $buttons[] = ["text" => TextFormat::colorize("&" . $code . $name) . $mark];
        }
        return ["type" => "form", "title" => $this->title, "content" => "", "buttons" => $buttons];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) return;
        $keys = array_keys(ColorUtils::getAll());
        $code = $keys[(int) $data] ?? null;
        if ($code !== null) {
            ($this->callback)($code);
        }
    }
}
