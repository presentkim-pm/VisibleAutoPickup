<?php

/**
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author       PresentKim (debe3721@gmail.com)
 * @link         https://github.com/PresentKim
 * @license      https://www.gnu.org/licenses/lgpl-3.0 LGPL-3.0 License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);

namespace kim\present\visibleautopickup;

use pocketmine\player\Player;
use pocketmine\utils\Config;

/** Whether each player has automatic pickup on, saved in the data folder */
final class PickupPreferences{

    /** File that saves the preferences, in the data folder */
    private const string FILE_NAME = "players.yml";

    private Config $config;

    public function __construct(string $dataFolder){
        if(!is_dir($dataFolder)){
            @mkdir($dataFolder, 0777, true);
        }
        $this->config = new Config($dataFolder . self::FILE_NAME, Config::YAML);
    }

    /** Players that never changed it have it on */
    public function isEnabled(Player $player) : bool{
        return (bool) $this->config->get(self::keyOf($player->getXuid(), $player->getName()), true);
    }

    /** Sets whether the player has it on, and saves it */
    public function setEnabled(Player $player, bool $enabled) : void{
        $key = self::keyOf($player->getXuid(), $player->getName());
        if($enabled){
            // On is the default, so there is nothing to keep
            $this->config->remove($key);
        }else{
            $this->config->set($key, false);
        }
        $this->config->save();
    }

    /**
     * The key that identifies a player in the file: the XUID, or the lowercased name for players without one
     * (the XUID is empty when the server runs with xbox-auth disabled).
     */
    public static function keyOf(string $xuid, string $name) : string{
        return $xuid !== "" ? $xuid : strtolower($name);
    }
}
