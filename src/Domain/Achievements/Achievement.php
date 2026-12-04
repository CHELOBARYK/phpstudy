<?php
namespace App\Domain\Achievements;

class Achievement {
    public function __construct(
        private string $id,
        private string $titleKey,
        private string $descKey, 
        private string $icon = "<3"
    ) {}

    //getters
    public function getId():string {return $this->id;}
    public function getTitleKey():string {return $this->titleKey;}
    public function getDecrpKey():string {return $this->descKey;}
    public function getIcon():string {return $this->icon;}

}