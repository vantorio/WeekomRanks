<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use pocketmine\utils\Config;
use weekom\module\misc\Database;
use weekom\WeekomRankLoader;
use function array_keys;
use function array_values;
use function file_exists;
use function json_decode;
use function json_encode;
use function strtolower;
use const JSON_THROW_ON_ERROR;

final class RankRepository
{
    /** @var array<string, Rank> */
    private array $ranks = [];

    /**
     * @throws \JsonException
     */
    public function __construct()
    {
        $this->loadFromDb();

        if (empty($this->ranks)) {
            $this->migrateFromYaml();
        }
    }

    /**
     * @throws \JsonException
     */
    private function loadFromDb(): void
    {
        $rows = [];
        Database::get()->executeSelect("rank.load_all", [], function (array $result) use (&$rows): void {
            $rows = $result;
        });
        Database::waitAll();

        foreach ($rows as $row) {
            $name = $row["name"];
            $this->ranks[$name] = new Rank(
                $name,
                $row["display_name"],
                $row["nametag_format"],
                $row["chat_format"],
                $row["color"],
                json_decode($row["permissions"], true, 512, JSON_THROW_ON_ERROR),
                json_decode($row["perks"], true, 512, JSON_THROW_ON_ERROR)
            );
        }
    }

    /**
     * @throws \JsonException
     */
    private function migrateFromYaml(): void
    {
        $path = WeekomRankLoader::getInstance()->getDataFolder() . "ranks.yml";
        if (!file_exists($path)) {
            $this->createDefaultRank();
            return;
        }

        $config = new Config($path, Config::YAML);
        $ranksData = $config->get("ranks", []);
        if (empty($ranksData)) {
            $this->createDefaultRank();
            return;
        }

        foreach ($ranksData as $name => $data) {
            $rank = new Rank(
                $name,
                $data["display"] ?? $name,
                $data["nametag"] ?? "&7{name}",
                $data["chat"] ?? "&7{player} &8» &f{msg}",
                $data["color"] ?? "7",
                $data["permissions"] ?? [],
                $data["perks"] ?? []
            );
            $this->ranks[$name] = $rank;
            $this->saveRankToDb($rank);
        }
    }

    /**
     * @throws \JsonException
     */
    private function createDefaultRank(): void
    {
        $rank = new Rank("default", "Default", "&7{name}", "&7{player} &8» &f{msg}", "7", [], []);
        $this->ranks["default"] = $rank;
        $this->saveRankToDb($rank);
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

    /**
     * @throws \JsonException
     */
    public function saveRank(Rank $rank): void
    {
        $name = strtolower($rank->getName());
        $this->ranks[$name] = $rank;
        $this->saveRankToDb($rank);
    }

    public function deleteRank(string $name): bool
    {
        $name = strtolower($name);
        if ($name === "default" || !isset($this->ranks[$name])) {
            return false;
        }

        unset($this->ranks[$name]);

        Database::get()->executeChange("rank.delete", ["name" => $name]);
        return true;
    }

    /**
     * @throws \JsonException
     */
    private function saveRankToDb(Rank $rank): void
    {
        Database::get()->executeChange("rank.save", [
            "name" => strtolower($rank->getName()),
            "display_name" => $rank->getDisplayName(),
            "color" => $rank->getColor(),
            "nametag_format" => $rank->getNametagFormat(),
            "chat_format" => $rank->getChatFormat(),
            "permissions" => json_encode($rank->getPermissions(), JSON_THROW_ON_ERROR),
            "perks" => json_encode($rank->getPerks(), JSON_THROW_ON_ERROR)
        ]);
    }
}
