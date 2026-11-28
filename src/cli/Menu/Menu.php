<?php
namespace App\Cli\Menu;

use App\Domain\MenuChoice;
use App\Infrastructure\Translator;

class Menu {

    private array $choices = [];

    public function __construct(private Translator $t) {
        $this->choices = []; 
    }

    function addChoice(MenuChoice $action, array|string $label, int $id, bool $visible = true, array $payload=[]):self {
        if (isset($this->choices[$id])) {
            // throw new \LogicException("Duplicate menu key:".$id);
        }

        $this->choices[$id]=["label"=>$label, "action"=>$action, "visible"=>$visible, "payload"=>$payload];

        return $this;
    }

    public function getAllChoices():array {
        return $this->choices;
    }

    public function changeVisibility(int $id, bool $value):self {
        $visibility = $value;

        $this->choices[$id]["visible"] = $visibility;

        return $this;
    }

    public function addHiddenChoice(string $label, string $action):self {
        if (isset($this->choices[$action])) {
            throw new \LogicException("Duplicate menu key:".$action);
        }

        $this->choices[$action]=["label"=>$label, "action"=>$action, "visible"=>false];
        return $this;
    } 
}