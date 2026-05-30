<?php

declare(strict_types=1);

namespace weekom\module;

use pocketmine\command\Command;
use pocketmine\event\Listener;
use pocketmine\Server;
use weekom\module\misc\ModuleInterface;
use weekom\WeekomRankLoader;

abstract class Module implements ModuleInterface
{
    public function registerListener(Listener $listener): void
    {
        Server::getInstance()->getPluginManager()->registerEvents($listener, WeekomRankLoader::getInstance());
    }

    public function registerCommand(Command $command): void
    {
        $commandMap = Server::getInstance()->getCommandMap();
        $commandMap->register('weekom', $command);
    }
}