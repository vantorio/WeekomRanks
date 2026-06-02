<?php

declare(strict_types=1);

namespace weekom\module\misc;

use poggit\libasynql\DataConnector;
use poggit\libasynql\libasynql;
use weekom\WeekomRankLoader;

final class Database
{
    private static ?DataConnector $connector = null;

    public static function init(WeekomRankLoader $plugin): void
    {
        if (self::$connector !== null) {
            return;
        }

        $config = $plugin->getConfig();

        self::$connector = libasynql::create($plugin, $config->get("database"), [
            "sqlite" => "database/schema.sqlite.sql",
            "mysql" => "database/schema.mysql.sql"
        ]);

        self::$connector->executeGeneric("table.player_ranks");
        self::$connector->executeGeneric("table.player_colors");
        self::$connector->executeGeneric("table.player_temp_ranks");
        self::$connector->executeGeneric("table.ranks");
        self::$connector->waitAll();

        $driver = $config->get("database")["type"] ?? "sqlite";
        $queriesFile = $driver === "mysql" ? "database/queries.mysql.sql" : "database/queries.sql";
        self::$connector->loadQueryFile($plugin->getResource($queriesFile));
    }

    public static function get(): DataConnector
    {
        if (self::$connector === null) {
            throw new \RuntimeException("Database not initialized");
        }
        return self::$connector;
    }

    public static function close(): void
    {
        if (self::$connector !== null) {
            self::$connector->close();
            self::$connector = null;
        }
    }

    public static function waitAll(): void
    {
        if (self::$connector !== null) {
            self::$connector->waitAll();
        }
    }
}
