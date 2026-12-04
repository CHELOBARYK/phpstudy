<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Cli\AuthRegManager;
use App\Cli\consolePrinter;
use App\Cli\Dashboard\Dashboard;
use App\Cli\Game;
use App\cli\Input;
use App\Cli\Menu\MenuFactory;
use App\Cli\Menu\MenuRender;
use App\Domain\Parser;
use App\cli\UserInteraction;
use App\Domain\Achievements\AchievementsManager;
use App\Domain\catFabric;
use App\Domain\UserFactory;
use App\Infrastructure\AchievementStorage;
use App\Infrastructure\jsonCat;
use App\Infrastructure\Translator;
use App\Infrastructure\Env;
use App\Infrastructure\UserStorage;
use App\Infrastructure\LanguageStorage;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$secretCode = Env::get("SECRET_CODE");
$lang = new Translator('en_us');
$userFactory = new UserFactory;
$printer = new consolePrinter();
$catFabric = new catFabric();
$userStorage = new UserStorage(__DIR__."../../storage/");
$input = new Input;
$menuFactory = new MenuFactory($lang);
$ui = new UserInteraction($printer, $lang, $catFabric, $userFactory, $input);
$authManager = new AuthRegManager($userStorage,$ui, $printer, $lang);
$parser = new Parser();


$agreement = $ui->askYesNo($lang->t("create.perm.question"));
if($agreement===false) {exit(0);}
$user = $authManager->start();

$allAchievements = new AchievementStorage(__DIR__."../../game_data/Achievements.json")->loadAllAchievements();
$achievements = new AchievementsManager($user, $allAchievements);
$catSaveFile = new jsonCat(__DIR__."../../storage/", $user->getId());
$lang->setLanguage($user->getLang());

$cat=$catSaveFile->load();
$mainMenu = $menuFactory->createMainMenu();
$avaivableLangs = LanguageStorage::loadLanguages();


while ($cat===null) {
    $printer->printText($lang->t("game.title"));
    $cat = $ui->collectCatData($user->getId());
    $catSaveFile->save($cat);
}

$cat->attachObserver($achievements);
$langMenu = $menuFactory->createLangMenu($avaivableLangs);
$dashboard = new Dashboard($printer, $cat, new MenuRender($lang));

$game = new Game($cat, $user, $secretCode, $printer, $lang, $catSaveFile,
$mainMenu, $langMenu, $dashboard, $input, $userStorage, $parser, $achievements, $ui);

$game->run();