<?php

declare(strict_types=1);

namespace weekom\module\misc;

final class ColorUtils
{
    private const COLORS = [
        "0" => "Black",
        "1" => "Dark Blue",
        "2" => "Dark Green",
        "3" => "Dark Aqua",
        "4" => "Dark Red",
        "5" => "Dark Purple",
        "6" => "Gold",
        "7" => "Gray",
        "8" => "Dark Gray",
        "9" => "Blue",
        "a" => "Green",
        "b" => "Aqua",
        "c" => "Red",
        "d" => "Light Purple",
        "e" => "Yellow",
        "f" => "White"
    ];

    private const LIGHTER = [
        "0" => "8", "1" => "9", "2" => "a", "3" => "b",
        "4" => "c", "5" => "d", "6" => "e", "7" => "f",
        "8" => "7", "9" => "b", "a" => "e", "b" => "f",
        "c" => "6", "d" => "f", "e" => "f", "f" => "f"
    ];

    public static function getName(string $code): string
    {
        return self::COLORS[$code] ?? "Unknown";
    }

    public static function getLighter(string $code): string
    {
        return self::LIGHTER[$code] ?? "f";
    }

    /** @return array<string, string> code => name */
    public static function getAll(): array
    {
        return self::COLORS;
    }
}
