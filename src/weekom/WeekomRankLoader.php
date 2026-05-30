<?php

declare(strict_types=1);

namespace weekom;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use weekom\module\misc\Database;
use weekom\module\misc\KnownModuleNames;
use weekom\module\ModuleManager;
use weekom\module\types\perks\PerkModule;
use weekom\module\types\permissions\PermissionModule;
use weekom\module\types\permissions\commands\ColorCommand;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\vip\VipModule;
use function file_exists;
use function file_put_contents;
use function is_dir;
use function mkdir;
use function yaml_emit;
use const YAML_UTF8_ENCODING;

final class WeekomRankLoader extends PluginBase
{
    use SingletonTrait;

    public function onEnable(): void
    {
        self::setInstance($this);

        $this->saveDefaultConfig();
        $this->initDefaultFiles();
        Database::init($this);

        ModuleManager::getInstance();

        $this->registerModules();
    }

    public function onDisable(): void
    {
        $rankModule = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        if ($rankModule instanceof RankModule) {
            $rankModule->onDisable();
        }

        Database::waitAll();
        Database::close();
    }

    private function initDefaultFiles(): void
    {
        $dataFolder = $this->getDataFolder();
        if (!is_dir($dataFolder)) {
            mkdir($dataFolder, 0777, true);
        }

        if (!file_exists($dataFolder . "ranks.yml")) {
            $this->writeDefaultRanks();
        }
        if (!file_exists($dataFolder . "perks.yml")) {
            $this->writeDefaultPerks();
        }
    }

    private function writeDefaultRanks(): void
    {
        $ranks = [
            "ranks" => [
                "default" => [
                    "display" => "Default",
                    "color" => "7",
                    "nametag" => "&7{name}",
                    "chat" => "&7{player} &8» &f{msg}",
                    "permissions" => [],
                    "perks" => []
                ],
                "vip" => [
                    "display" => "VIP",
                    "color" => "9",
                    "nametag" => "&8[{color}{display_name}&8] &r{lc}{name}",
                    "chat" => "&8[{color}{display_name}&8] &r{lc}{player} &r&8» &r{msg}",
                    "permissions" => [
                        "weekom.command.fly",
                        "weekom.command.nick"
                    ],
                    "perks" => ["color_change"]
                ],
                "developer" => [
                    "display" => "Developer",
                    "color" => "4",
                    "nametag" => "&8[{color}{display_name}&8] &r{lc}{name}",
                    "chat" => "&8[{color}{display_name}&8] &r{lc}{player} &r&8» &r{msg}",
                    "permissions" => ["*"],
                    "perks" => []
                ],
                "owner" => [
                    "display" => "Owner",
                    "color" => "5",
                    "nametag" => "&8[{color}{display_name}&8] &r{lc}{name}",
                    "chat" => "&8[{color}{display_name}&8] &r{lc}{player} &r&8» &r{msg}",
                    "permissions" => ["*"],
                    "perks" => []
                ]
            ]
        ];
        file_put_contents($this->getDataFolder() . "ranks.yml", yaml_emit($ranks, YAML_UTF8_ENCODING));
    }

    private function writeDefaultPerks(): void
    {
        $perks = [
            "perks" => [
                "color_change" => [
                    "description" => "Allows changing chat color with /color",
                    "permissions" => ["weekom.rank.color"]
                ]
            ]
        ];
        file_put_contents($this->getDataFolder() . "perks.yml", yaml_emit($perks, YAML_UTF8_ENCODING));
    }

    private function registerModules(): void
    {
        ModuleManager::getInstance()->addModule(KnownModuleNames::RANK_MODULE, new RankModule());
        ModuleManager::getInstance()->addModule(KnownModuleNames::PERK_MODULE, new PerkModule());
        ModuleManager::getInstance()->addModule(KnownModuleNames::PERMISSION_MODULE, new PermissionModule());
        ModuleManager::getInstance()->addModule(KnownModuleNames::VIP_MODULE, new VipModule());

        $this->getServer()->getCommandMap()->register("weekom", new ColorCommand());
    }
}
