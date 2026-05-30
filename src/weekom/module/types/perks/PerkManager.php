<?php

declare(strict_types=1);

namespace weekom\module\types\perks;

use pocketmine\utils\Config;
use weekom\WeekomRankLoader;

final class PerkManager
{
    private Config $perkConfig;

    /** @var array<string, Perk> */
    private array $perks = [];

    public function __construct()
    {
        $this->perkConfig = new Config(WeekomRankLoader::getInstance()->getDataFolder() . "perks.yml", Config::YAML);
        $this->loadPerks();
    }

    private function loadPerks(): void
    {
        $perksData = $this->perkConfig->get("perks", []);
        foreach ($perksData as $name => $data) {
            $this->perks[$name] = new Perk(
                $name,
                $data["description"] ?? "",
                $data["permissions"] ?? []
            );
        }
    }

    public function getPerk(string $name): ?Perk
    {
        return $this->perks[$name] ?? null;
    }

    /** @return string[] */
    public function getPerkPermissions(string $name): array
    {
        $perk = $this->getPerk($name);
        return $perk?->getPermissions() ?? [];
    }
}
