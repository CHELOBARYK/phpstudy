<?php
namespace App\Domain;

use App\Cli\Menu\Menu;

class Parser {
    function parseChoice(Menu $menu, string $input): array {
        $userChoice = $menu->getAllChoices()[trim($input)] ?? ["action"=>null];

        return $userChoice;
    }
}