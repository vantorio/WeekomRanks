<?php

declare(strict_types=1);

namespace weekom\module\misc;

interface ModuleInterface
{
    public function getName(): string;

    public function onEnable(): void;

    public function onDisable(): void;
}