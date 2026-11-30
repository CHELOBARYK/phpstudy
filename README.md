# CAT game *v0.2.0b*
![Cute cat](screenshots/happy_cat.png)

A test Tamagotchi-style game featuring a cat.

## What’s in the game?
- Offline progress: while you’re away from the game, your cat loses happiness and hunger points
- Save your cat to a file
- Play and feed your cat to keep it happy
- **Several secrets!** Try to find them all
- ASCII graphics

### Changelog:
#### Fix
- Fixed a date format issue that prevented birthdays from ever being celebrated
#### New features
- Achievement system: all discovered secrets are now tracked as achievements
- Dynamic language loading: add your own language translations
- User profiles
- Link your cat to a user account

## GETTING STARTED
1. Download the ZIP file from the [releases page](https://github.com/CHELOBARYK/phpstudy/releases/latest)
2. Extract it to any folder of your choice
3. Run `Play.bat` to open the command line
4. Enjoy the game! :3
#
#### FOR DEVELOPERS (local setup)
1. Clone the repository
2. Run `composer install`
3. Rename `.env.example` to `.env`
4. Enter your own values
5. Run `php bin/play.php` in your terminal

#### FOR TRANSLATORS
1. Go to the `/lang/` directory
2. Copy `en_us.json`
3. Edit the text as desired, but do not change the keys
4. Add `_meta:name` and `_meta:locale` (the _meta:locale must match the filename)
5. Launch the game; your language should now appear in the "Languages" menu

## TECH STACK
- PHP 8.5
- Composer
- PHPUnit
- JSON
#
- Please send any bugs or ideas to me via Telegram or by opening a GitHub issue: [GitHub Issues](https://github.com/CHELOBARYK/phpstudy/issues)
- Link to the updates channel: [*click here*](https://t.me/catGame_updates)