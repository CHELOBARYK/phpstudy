<?php
namespace App\Infrastructure;

class LanguageStorage {
    public static string $langFilepath = __DIR__."/../../lang";

    public static function loadLanguages(): array {
        $languagesFiles = [];
        $languages = [];

        // [ru_ru.json etc]

        $languagesFiles = array_diff(scandir(self::$langFilepath."/"), [".",".."]);

        foreach($languagesFiles as $language) {
            $file = self::$langFilepath."/".$language;
            $data = json_decode(file_get_contents($file),1) ?? ["_meta.name"=>null, "_meta.locale"=>null];

            $languages[] = ["name"=>$data["_meta.name"], "locale"=>$data["_meta.locale"]];
        }
        return $languages;
    }
}