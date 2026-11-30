<?php
namespace App\Cli;

use App\Domain\Cat;
use App\Domain\User;
use App\Cli\Dashboard\Dashboard;
use App\cli\Input;
use App\Cli\Menu\Menu;
use App\cli\UserInteraction;
use App\Domain\Achievements\AchievementsManager;
use App\Domain\Parser;
use App\Infrastructure\JsonCat;
use App\Infrastructure\Translator;
use App\Infrastructure\UserStorage;
use App\Domain\MenuChoice;

class Game {

    private Menu $currentMenu;

    public function __construct(
        private Cat $cat,
        private User $user, 
        private string $secretCode,

        private ConsolePrinter $printer,
        private Translator $lang,
        private JsonCat $saveFile,
        private Menu $mainMenu,
        private Menu $langMenu,
        private Dashboard $dashboard,
        private Input $input,
        private UserStorage $userStorage,
        private Parser $parser,
        private AchievementsManager $achievements,
        private UserInteraction $ui
    ){
        $this->currentMenu = $mainMenu;
    }

    public function run():void {
        $this->handleOfflineTime();

        while (true) {
            $this->mainMenu->changeVisibility(12, $this->cat->isInBox());
            // render
            $this->printer->clearScreen();
            $this->dashboard->render($this->currentMenu, $this->cat);
            $parsedChoice = $this->parser->parseChoice($this->currentMenu,$this->input->inputText("> "));
            $this->printer->clearScreen();

            if($parsedChoice["action"]===null){$this->input->inputText($this->lang->t("menu.choice.invalid")); continue;}

            if($this->handleSystemChoices($parsedChoice)) {continue;}

            $msgs = $this->handleGameActions($parsedChoice);
            if(empty($msgs)) {
                $this->input->inputText($this->lang->t("menu.choice.invalid"));
            } else {
                $this->showNewAchievements();
                $this->printer->printArrAndWaitEnter($this->lang->translateArr($msgs));
            }
            
            //saving
            $this->saveFile->save($this->cat);
            $this->userStorage->saveUser($this->user);
        }
    }

    public function handleOfflineTime() {
        $lastSaveTime = $this->saveFile->getLastSaved();
        $HoursPassed = floor((time()-$lastSaveTime)/3600);
        $offline = $this->cat->applyOfflineTime($HoursPassed);
        
        if ($offline!==[]) {
            $this->printer->printArrAndWaitEnter($this->lang->translateArr($offline));
            $offline=[];
        }
    }

    public function handleSystemChoices(array $choice):bool {
        switch ($choice["action"]) {
            case MenuChoice::Language: $this->currentMenu=$this->langMenu; return true;
            case MenuChoice::ToMainMenu: $this->currentMenu=$this->mainMenu; return true;
            case MenuChoice::Exit:
                $this->saveFile->save($this->cat);
                $this->userStorage->saveUser($this->user);
                exit(0);
            case MenuChoice::DeleteCat:
                if ($this->ui->askYesNo($this->lang->t("menu.deletion"))===false) {return true;}
                $this->saveFile->delete();
                $this->printer->printText($this->lang->t("cat.deletion.warning"));
                exit(0);
            case MenuChoice::Achievements:
                $this->renderAchievements();
                return true;

            case MenuChoice::ChangeLang:
                $this->lang->setLanguage($choice["payload"]["locale"]);
                $this->user->setLang($choice["payload"]["locale"]);
                return true;
                
            case MenuChoice::ChangeName:
                $this->cat->setName($this->ui->renameCat());
                return true;

            case "Verity":
                $this->cat->setHappiness(100);
                return true;
        };

        return false;
    }

    public function handleGameActions(array $choice):array {
        $cat = $this->cat;
        $messages = match ($choice["action"]) {
             MenuChoice::UnboxCat => $cat->unbox(),
             MenuChoice::Feed => $cat->feed(),
             MenuChoice::Pet => $cat->pet(),
             MenuChoice::Play => $cat->play(),
             MenuChoice::View => $cat->yearlyVetLab(),
             "kill" => $cat->death(),
             "put in box" => $cat->box(),
             $this->secretCode => $cat->resurrect(),
        };

        return $messages;
    }

    public function renderAchievements():void {
        $msgs = [];
        if($this->user->getAchievements()===[]) {$this->printer->printTextAndWaitEnter($this->lang->t("menu.no_achievements")); return;}
        foreach ($this->user->getAchievements() as $achId) {
            $ach = $this->achievements->getAchievement($achId);
            $transAch=$this->lang->translateArr([["key"=>$ach["titleKey"],"params"=>[]], ["key"=>$ach["descKey"],"params"=>[]]]);
            $msgs[] = $ach["icon"]." ".$transAch[0].PHP_EOL.$transAch[1].PHP_EOL;
        }
        $this->printer->printArrAndWaitEnter($msgs);
    }

    public function showNewAchievements(){
        $achievementsArr = $this->achievements->showNewAchievement();
        if(!empty($achievementsArr)) {
            foreach($achievementsArr as $ach) {
                $transAch=$this->lang->translateArr([["key"=>$ach->getTitleKey(),"params"=>[]], ["key"=>$ach->getDecrpKey(),"params"=>[]]]);
                $msg = $ach->getIcon()." ".$transAch[0].PHP_EOL.$transAch[1].PHP_EOL;
                $this->printer->printText($msg);
            }
        }
    }

}