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

use kim\present\lib\command\BaseCommand;
use kim\present\lib\command\completion\CompletionRegistry;
use kim\present\lib\command\config\CommandConfigData;
use kim\present\lib\command\constraint\InGameConstraint;
use kim\present\lib\command\enum\Enum;
use kim\present\lib\command\overload\Overload;
use kim\present\lib\command\parameter\defaults\EnumParameter;
use kim\present\lib\command\translator\ClosureMessageTranslator;
use kim\present\utils\playsound\FeedbackSounds;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;

/** `/autopickup [on|off]` : lets a player turn automatic pickup on or off for themselves */
final class AutoPickupCommand extends BaseCommand{
    public const PERMISSION = "visibleautopickup.command";

    public function __construct(
        private readonly Main $plugin,
        private readonly PickupPreferences $preferences,
        private readonly bool $feedbackSound
    ){
        CompletionRegistry::getInstance()->activate($plugin);

        parent::__construct(
            "autopickup",
            $plugin,
            new CommandConfigData("autopickup", [
                "name" => "autopickup",
                "permission" => "true",
                "aliases" => ["ap"]
            ]),
            new ClosureMessageTranslator(
                static function(string $id, array $params, ?CommandSender $sender) use ($plugin) : ?string{
                    $translated = $plugin->translate($id, $params, $sender);
                    return $translated === $id ? null : $translated; // null falls back to the English default
                }
            )
        );
        // Keeps the permission and the `visibleautopickup.command` of plugin.yml, instead of `autopickup.cmd`
        $this->mainPermission = self::PERMISSION;
        $this->setPermission(self::PERMISSION);

        $this->addConstraint(new InGameConstraint());

        // /autopickup [on|off] : toggles when the state is omitted
        $this->addOverload((new Overload($this))
            ->addParameter(new EnumParameter("state", true, new Enum("on|off", ["on" => true, "off" => false])))
            ->setHandler(function(CommandSender $sender, array $args) : bool{
                if($sender instanceof Player){
                    $state = $args["state"] ?? null;
                    $this->setEnabled($sender, is_bool($state) ? $state : !$this->preferences->isEnabled($sender));
                }
                return true;
            })
        );
    }

    /** Sets whether the player has automatic pickup on, and tells the player on the action bar */
    private function setEnabled(Player $player, bool $enabled) : void{
        $this->preferences->setEnabled($player, $enabled);
        $player->sendActionBarMessage($this->plugin->translate(
            $enabled ? "visibleautopickup.enabled" : "visibleautopickup.disabled",
            [],
            $player
        ));
        if($this->feedbackSound){
            ($enabled ? FeedbackSounds::toggleOn() : FeedbackSounds::toggleOff())->send($player);
        }
    }
}
