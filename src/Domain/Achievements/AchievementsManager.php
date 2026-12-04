<?php
namespace App\Domain\Achievements;

use App\Domain\Cat;
use App\Domain\User;
use App\Domain\Achievements\ObserverInterface;
use App\Domain\Achievements\Achievement;

/*
    - gots notif from $cat 
    - makes an array with ach
*/

class AchievementsManager implements ObserverInterface{
    // private array $allAchievements =[];
    private array $achievements = [];
    private string $filePath;

    public function __construct(
        private User $user,
        private readonly array $allAchievements
    ){
        $this->achievements;
        $this->allAchievements;
    }
    
    public function update(string $event, mixed $cat){
        if(isset($this->allAchievements[$event])){
            $this->addAchievement($this->allAchievements[$event], $event);
        }
        else {
            throw new \LogicException("ACH DOESNT EXIST: ".$event);
        }
    }

    public function isNewAchievement(Achievement $achievement):bool {
        return !$this->user->hasAchievement($achievement->getId());
    }

    public function addAchievement(array $params, string $event):void {
        $achievement = new Achievement(
            id: $event,
            titleKey: $params["titleKey"],
            descKey: $params["descKey"],
            icon: $params["icon"],
        );
        if ($this->isNewAchievement($achievement)) {
            $this->achievements[] = $achievement;
            $this->user->unlockAchievement($achievement->getId());
        }
        else {return;}
    }

    public function showNewAchievement():array {
        $new = $this->achievements;
        $this->achievements = [];
        return $new;
    }

    public function getAchievement(string $id):array {
        return $this->allAchievements[$id];
    }
}