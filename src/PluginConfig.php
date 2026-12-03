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

use kim\present\configreader\ConfigReader;

final readonly class PluginConfig{

    /**
     * @param array<string, true> $disabledWorlds world folder name => true
     * @param int                 $pickupDelay    ticks before the drops are pulled to the owner
     * @param float               $maxDistance    blocks between the owner and the drops (or the killed mob)
     * @param bool                $playerToggle   whether players can turn it off for themselves with a command
     * @param bool                $feedbackSound  whether the sound of the toggle command is played
     */
    private function __construct(
        public array $disabledWorlds,
        public int $pickupDelay,
        public bool $experience,
        public float $maxDistance,
        public bool $playerToggle,
        public bool $feedbackSound
    ){}

    /** Reads the config, invalid values are replaced with the defaults and reported as warnings of the reader */
    public static function fromReader(ConfigReader $reader) : self{
        $disabledWorlds = [];
        foreach($reader->stringList("disabled-worlds") as $name){
            $disabledWorlds[$name] = true;
        }

        return new self(
            $disabledWorlds,
            $reader->ticks("pickup-delay", 0.5, 1),
            $reader->bool("experience", true),
            $reader->float("max-distance", 16.0, 1.0),
            $reader->bool("player-toggle", false),
            $reader->bool("feedback-sound", true)
        );
    }

    public function isWorldDisabled(string $folderName) : bool{
        return isset($this->disabledWorlds[$folderName]);
    }
}
