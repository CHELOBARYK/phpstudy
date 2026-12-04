<?php
namespace App\Infrastructure;

class AchievementStorage {
    public function __construct(
        private string $filePath
    ){
        $this->filePath;
    }
    
    public function loadAllAchievements(): array {
        if (!is_file($this->filePath)) {return [];}
        $achs = json_decode(file_get_contents($this->filePath),1) ?? ["unboxed"=>[]];
        return $achs;
    }
}