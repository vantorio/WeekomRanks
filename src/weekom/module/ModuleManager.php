<?php

declare(strict_types=1);

namespace weekom\module;

use pocketmine\utils\SingletonTrait;

final class ModuleManager
{
    use SingletonTrait;

    /** @var Module[] */
    private array $modules = [];

    public function addModule(string $name, Module $module): void
    {
        $name = strtolower($name);
        $this->modules[$name] = $module;
        $module->onEnable();
    }

    public function getModule(string $name): ?Module
    {
        $name = strtolower($name);
        return $this->modules[$name] ?? null;
    }

    public function removeModule(string $name, Module $module): void
    {
        $name = strtolower($name);
        $module->onDisable();
        unset($this->modules[$name]);
    }

    public function getModules(): array
    {
        return $this->modules;
    }
}