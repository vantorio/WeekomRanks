<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

use weekom\module\misc\Database;

final class PlayerDataRepository
{
    public function loadPlayerRank(string $playerName, callable $callback): void
    {
        Database::get()->executeSelect("player_rank.load", [
            "player_name" => $playerName
        ], function (array $rows) use ($callback): void {
            $callback($rows[0]["rank_name"] ?? "default");
        });
    }

    public function savePlayerRank(string $playerName, string $rankName): void
    {
        Database::get()->executeChange("player_rank.save", [
            "player_name" => $playerName,
            "rank_name" => $rankName
        ]);
    }

    public function loadPlayerColor(string $playerName, callable $callback): void
    {
        Database::get()->executeSelect("player_color.load", [
            "player_name" => $playerName
        ], function (array $rows) use ($callback): void {
            $callback($rows[0]["color_code"] ?? "");
        });
    }

    public function savePlayerColor(string $playerName, string $colorCode): void
    {
        Database::get()->executeChange("player_color.save", [
            "player_name" => $playerName,
            "color_code" => $colorCode
        ]);
    }

    public function loadPlayerTempRank(string $playerName, callable $callback): void
    {
        Database::get()->executeSelect("player_temp_rank.load", [
            "player_name" => $playerName
        ], function (array $rows) use ($callback): void {
            if (empty($rows)) {
                $callback(null, null);
            } else {
                $callback($rows[0]["rank_name"], (int) $rows[0]["expires_at"]);
            }
        });
    }

    public function savePlayerTempRank(string $playerName, string $rankName, int $expiresAt): void
    {
        Database::get()->executeChange("player_temp_rank.save", [
            "player_name" => $playerName,
            "rank_name" => $rankName,
            "expires_at" => $expiresAt
        ]);
    }

    public function deletePlayerTempRank(string $playerName): void
    {
        Database::get()->executeChange("player_temp_rank.delete", [
            "player_name" => $playerName
        ]);
    }

    public function getAllPlayerRanks(callable $callback): void
    {
        Database::get()->executeSelect("player_rank.list_all", [], function (array $rows) use ($callback): void {
            Database::get()->executeSelect("player_temp_rank.player_list", [], function (array $tempRows) use ($callback, $rows): void {
                $tempMap = [];
                foreach ($tempRows as $t) {
                    $tempMap[$t["player_name"]] = $t;
                }
                $result = [];
                foreach ($rows as $r) {
                    $pn = $r["player_name"];
                    $result[] = [
                        "name" => $pn,
                        "rank" => $r["rank_name"],
                        "temp" => isset($tempMap[$pn]),
                        "expires" => $tempMap[$pn]["expires_at"] ?? null
                    ];
                }
                $callback($result);
            });
        });
    }
}
