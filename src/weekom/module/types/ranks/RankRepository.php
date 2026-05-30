<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use pocketmine\utils\Config;
use weekom\WeekomRankLoader;
use function array_keys;
use function array_values;
use function strtolower;

final class RankRepository
{
    private Config $config;

    /** @var array<string, Rank> */
    private array $ranks = [];

    public function __construct()
    {
        $this->config = new Config(WeekomRankLoader::getInstance()->getDataFolder() . "ranks.yml", Config::YAML);
        $this->loadRanks();
    }

    private function loadRanks(): void
    {
        $ranksData = $this->config->get("ranks", []);
        foreach ($ranksData as $name => $data) {
            $this->ranks[$name] = $this->buildRank($name, $data);
        }
    }

    /** @param array<string, mixed> $data */
    private function buildRank(string $name, array $data): Rank
    {
        return new Rank(
            $name,
            $data["display"] ?? $name,
            $data["nametag"] ?? "&7{name}",
            $data["chat"] ?? "&7{player} &8» &f{msg}",
            $data["color"] ?? "7",
            $data["permissions"] ?? [],
            $data["perks"] ?? []
        );
    }

    public function getRank(string $name): ?Rank
    {
        return $this->ranks[strtolower($name)] ?? null;
    }

    public function getDefaultRank(): ?Rank
    {
        return $this->ranks["default"] ?? null;
    }

    /** @return Rank[] */
    public function getAllRanks(): array
    {
        return array_values($this->ranks);
    }

    public function hasRank(string $name): bool
    {
        return isset($this->ranks[strtolower($name)]);
    }

    /** @return string[] */
    public function getRankNames(): array
    {
        return array_keys($this->ranks);
    }

    public function saveRank(Rank $rank): void
    {
        $name = strtolower($rank->getName());
        $this->ranks[$name] = $rank;

        $all = $this->config->get("ranks", []);
        $all[$name] = [
            "display" => $rank->getDisplayName(),
            "color" => $rank->getColor(),
            "nametag" => $rank->getNametagFormat(),
            "chat" => $rank->getChatFormat(),
            "permissions" => $rank->getPermissions(),
            "perks" => $rank->getPerks()
        ];
        $this->config->set("ranks", $all);
        $this->config->save();
    }

    public function deleteRank(string $name): bool
    {
        $name = strtolower($name);
        if ($name === "default" || !isset($this->ranks[$name])) {
            return false;
        }

        unset($this->ranks[$name]);

        $all = $this->config->get("ranks", []);
        unset($all[$name]);
        $this->config->set("ranks", $all);
        $this->config->save();
        return true;
    }
}
