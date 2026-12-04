<?php
namespace App\Domain\Achievements;

enum CatEvents: string {
    case Died = "died";
    case Boxed = "boxed";
    case Unboxed = "unboxed";
    case Ressurected = "resurrected";
    case ManyCats = "many_cats";
}