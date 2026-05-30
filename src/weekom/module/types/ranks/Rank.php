<?php

declare(strict_types=1);

namespace weekom\module\types\ranks;

final class Rank
{
    /** @param string[] $permissions */
    public function __construct(
        private string  $name,
        private string  $displayName,
        private string  $nametagFormat,
        private string  $chatFormat,
        private string  $color,
        private array   $permissions = [],
        private array   $perks = []
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getNametagFormat(): string
    {
        return $this->nametagFormat;
    }

    public function getChatFormat(): string
    {
        return $this->chatFormat;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    /** @return string[] */
    public function getPermissions(): array
    {
        return $this->permissions;
    }

    /** @return string[] */
    public function getPerks(): array
    {
        return $this->perks;
    }
}
