<?php
namespace App\Cli\Menu;

use App\Cli\Menu\Menu;
use App\Infrastructure\Translator;

class MenuRender{
    public function __construct(
        private Translator $lang
    ){
        $this->lang = $lang;
    }

    function getLines (Menu $menu):array {
        $lines = [];

        foreach ($menu->getAllChoices() as $id=>$item) {
            if ($item["visible"]===false) {continue;}
            if (is_array($item["label"])) {
                $lines[] = " ".$id.". ".$this->lang->t($item["label"]["key"], $item["label"]["params"]);
                continue;
            }
            $lines[] = " ".$id.". ".$this->lang->t($item["label"]);
        }

        return $lines;
    }
}