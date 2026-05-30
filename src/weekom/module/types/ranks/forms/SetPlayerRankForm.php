<?php

declare(strict_types=1);

namespace weekom\module\types\ranks\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use weekom\module\ModuleManager;
use weekom\module\misc\KnownModuleNames;
use weekom\module\types\permissions\PermissionModule;
use weekom\module\types\ranks\RankModule;
use weekom\module\types\ranks\RankService;
use function ctype_digit;
use function strtolower;
use function trim;

final class SetPlayerRankForm implements Form
{
    public function jsonSerialize(): array
    {
        $rs = $this->getRankService();
        $rankOptions = [];
        foreach ($rs->getAllRanks() as $r) {
            $rankOptions[] = $r->getDisplayName() . " (" . $r->getName() . ")";
        }
        return [
            "type" => "custom_form",
            "title" => "Set Player Rank",
            "content" => [
                ["type" => "input", "text" => "Player name", "default" => "", "placeholder" => "Enter exact player name"],
                ["type" => "dropdown", "text" => "Rank", "options" => $rankOptions],
                ["type" => "toggle", "text" => "Temporary?", "default" => false],
                ["type" => "input", "text" => "Duration (e.g. 7d, 24h, 60m)", "default" => "", "placeholder" => "Leave empty for permanent"],
            ]
        ];
    }

    public function handleResponse(Player $player, mixed $data): void
    {
        if ($data === null) { $player->sendForm(new MainRankForm()); return; }

        $rs = $this->getRankService();
        $allRanks = $rs->getAllRanks();
        $targetName = trim($data[0] ?? "");
        $rankIdx = (int) ($data[1] ?? 0);
        $isTemp = (bool) ($data[2] ?? false);
        $durationRaw = trim($data[3] ?? "");

        if ($targetName === "") {
            $player->sendMessage(TextFormat::colorize(" &8»&r&c Player name is required."));
            return;
        }

        $rank = $allRanks[$rankIdx] ?? null;
        if ($rank === null) {
            $player->sendMessage(TextFormat::colorize(" &8»&r&c Invalid rank."));
            return;
        }

        $target = Server::getInstance()->getPlayerByPrefix($targetName);

        if ($isTemp && $durationRaw !== "") {
            $now = time();
            $expiresAt = self::parseDuration($durationRaw, $now);
            if ($expiresAt === null || $expiresAt <= $now) {
                $player->sendMessage(TextFormat::colorize(" &8»&r&c Invalid duration."));
                return;
            }
            $rs->setPlayerRankByName($targetName, $rank, $expiresAt);
        } else {
            $rs->setPlayerRankByName($targetName, $rank);
        }

        if ($target !== null && $target->isOnline()) {
            $this->getRankService()->applyNametag($target);

            $permModule = ModuleManager::getInstance()->getModule(KnownModuleNames::PERMISSION_MODULE);
            if ($permModule instanceof PermissionModule) {
                $permModule->getPermissionManager()->applyPlayerPermissions($target);
            }
            $target->sendMessage(TextFormat::colorize(" &8»&r&a Your rank has been updated."));
        }

        $player->sendMessage(TextFormat::colorize(" &8»&r&a Rank set for " . $targetName . "."));
        $player->sendForm(new MainRankForm());
    }

    private static function parseDuration(string $input, int $now): ?int
    {
        if (ctype_digit($input)) return $now + (int) $input;
        $unit = substr($input, -1);
        $val = (int) substr($input, 0, -1);
        return match ($unit) {
            "m" => $now + $val * 60,
            "h" => $now + $val * 3600,
            "d" => $now + $val * 86400,
            default => null
        };
    }

    private function getRankService(): RankService
    {
        $m = ModuleManager::getInstance()->getModule(KnownModuleNames::RANK_MODULE);
        return $m instanceof RankModule ? $m->getRankService() : throw new \RuntimeException("RankModule not available");
    }
}
