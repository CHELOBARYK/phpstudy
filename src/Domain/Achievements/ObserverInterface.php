<?php
namespace App\Domain\Achievements;

use App\Domain\Achievements\CatEvents;

interface ObserverInterface {
    public function update(string $event, mixed $subject);
}