<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use weekom\module\misc\ColorUtils;
use weekom\module\misc\Database;
use function strtolower;

final class RankService
{
    /** @var array<string, string> playerName => rankName */
    private array $playerRankCache = [];

    /** @var array<string, string> playerName => colorCode */
    private array $playerColorCache = [];

    public function __construct(
        private RankRepository       $rankRepo,
        private PlayerDataRepository $dataRepo
    ) {}

    /* ───── Rank definition access ───── */

    public function getRankRepo(): RankRepository
    {
        return $this->rankRepo;
    }

    public function getRank(string $name): ?Rank
    {
        return $this->rankRepo->getRank($name);
    }

    public function getAllRanks(): array
    {
        return $this->rankRepo->getAllRanks();
    }

    public function getRankNames(): array
    {
        return $this->rankRepo->getRankNames();
    }

    public function saveRank(Rank $rank): void
    {
        $this->rankRepo->saveRank($rank);
    }

    public function deleteRank(string $name): bool
    {
        return $this->rankRepo->deleteRank($name);
    }

    /* ───── Player rank ───── */

    public function loadPlayerRank(Player $player, ?callable $onLoaded = null): void
    {
        $name = strtolower($player->getName());
        $this->playerRankCache[$name] = "default";

        $this->dataRepo->loadPlayerRank($name, function (string $rankName) use ($player, $name, $onLoaded): void {
            $this->playerRankCache[$name] = $rankName;
            $rank = $this->rankRepo->getRank($rankName) ?? $this->rankRepo->getDefaultRank();
            if ($onLoaded !== null) {
                $onLoaded($player, $rank);
            }
        });
    }

    public function checkTempRank(Player $player, ?callable $onDone = null): void
    {
        $name = strtolower($player->getName());

        $this->dataRepo->loadPlayerTempRank($name, function (?string $tempRankName, ?int $expiresAt) use ($player, $name, $onDone): void {
            if ($tempRankName === null) {
                if ($onDone !== null) $onDone($player, false);
                return;
            }

            if (time() >= $expiresAt) {
                $this->dataRepo->deletePlayerTempRank($name);
                $default = $this->rankRepo->getDefaultRank();
                if ($default !== null) {
                    $this->setPlayerRank($player, $default);
                }
                if ($onDone !== null) $onDone($player, true);
            } else {
                if (($this->playerRankCache[$name] ?? null) === "default") {
                    $rank = $this->rankRepo->getRank($tempRankName);
                    if ($rank !== null) {
                        $this->setPlayerRank($player, $rank);
                    }
                }
                if ($onDone !== null) $onDone($player, false);
            }
        });
    }

    public function savePlayerRank(Player $player): void
    {
        $name = strtolower($player->getName());
        $rankName = $this->playerRankCache[$name] ?? null;
        if ($rankName === null) return;

        $this->dataRepo->savePlayerRank($name, $rankName);
    }

    public function getPlayerRank(Player $player): Rank
    {
        $name = strtolower($player->getName());
        $rankName = $this->playerRankCache[$name] ?? "default";
        return $this->rankRepo->getRank($rankName) ?? $this->rankRepo->getDefaultRank() ?? throw new \RuntimeException("No default rank defined");
    }

    /** @deprecated Use setPlayerRank instead */
    public function setPlayerRank(Player $player, Rank $rank, ?int $expiresAt = null): void
    {
        $this->setPlayerRankByName($player->getName(), $rank, $expiresAt);
    }

    public function setPlayerRankByName(string $playerName, Rank $rank, ?int $expiresAt = null): void
    {
        $name = strtolower($playerName);
        $this->playerRankCache[$name] = $rank->getName();

        $this->dataRepo->savePlayerRank($name, $rank->getName());

        if ($expiresAt !== null) {
            $this->dataRepo->savePlayerTempRank($name, $rank->getName(), $expiresAt);
        } else {
            $this->dataRepo->deletePlayerTempRank($name);
        }
    }

    /* ───── Player custom color ───── */

    public function loadPlayerColor(Player $player, ?callable $onLoaded = null): void
    {
        $name = strtolower($player->getName());
        $this->playerColorCache[$name] = "";

        $this->dataRepo->loadPlayerColor($name, function (string $colorCode) use ($player, $name, $onLoaded): void {
            $this->playerColorCache[$name] = $colorCode;
            if ($onLoaded !== null) $onLoaded($player, $colorCode);
        });
    }

    public function savePlayerColor(Player $player): void
    {
        $name = strtolower($player->getName());
        $code = $this->playerColorCache[$name] ?? "";
        if ($code === "") return;

        $this->dataRepo->savePlayerColor($name, $code);
    }

    public function getPlayerColor(Player $player): string
    {
        return $this->playerColorCache[strtolower($player->getName())] ?? "";
    }

    public function getEffectiveColor(Player $player): string
    {
        $custom = $this->getPlayerColor($player);
        return $custom !== "" ? $custom : $this->getPlayerRank($player)->getColor();
    }

    public function setPlayerColor(Player $player, string $colorCode): void
    {
        $name = strtolower($player->getName());
        $this->playerColorCache[$name] = $colorCode;
        $this->dataRepo->savePlayerColor($name, $colorCode);
    }

    /* ───── Player list ───── */

    public function getAllPlayerRanks(callable $callback): void
    {
        $this->dataRepo->getAllPlayerRanks($callback);
    }

    /* ───── Nametag ───── */

    public function applyNametag(Player $player): void
    {
        $rank = $this->getPlayerRank($player);
        $color = $this->getEffectiveColor($player);

        $format = $rank->getNametagFormat();
        $format = str_replace("{name}", $player->getName(), $format);
        $format = str_replace("{display_name}", $rank->getDisplayName(), $format);
        $format = str_replace("{color}", "&" . $color, $format);
        $format = str_replace("{lc}", "&" . ColorUtils::getLighter($color), $format);

        $player->setNameTag(TextFormat::colorize($format));
    }

    /* ───── Flush ───── */

    public function flushAll(): void
    {
        $db = Database::get();

        foreach ($this->playerRankCache as $playerName => $rankName) {
            $db->executeChange("player_rank.save", [
                "player_name" => $playerName,
                "rank_name" => $rankName
            ]);
        }
        foreach ($this->playerColorCache as $playerName => $colorCode) {
            if ($colorCode === "") continue;
            $db->executeChange("player_color.save", [
                "player_name" => $playerName,
                "color_code" => $colorCode
            ]);
        }

        Database::waitAll();
    }

    /* ───── Online players re-apply ───── */

    public function applyToAllOnline(): void
    {
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            $this->applyNametag($player);
        }
    }
}
