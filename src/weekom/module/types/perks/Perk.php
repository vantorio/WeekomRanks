<?php

declare(strict_types=1);

namespace weekom\module\types\perks;

final class Perk
{
    /** @param string[] $permissions */
    public function __construct(
        private string $name,
        private string $description = "",
        private array  $permissions = []
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    /** @return string[] */
    public function getPermissions(): array
    {
        return $this->permissions;
    }
}
