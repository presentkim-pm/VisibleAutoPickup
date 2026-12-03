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
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\Listener;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\scheduler\ClosureTask;
use pocketmine\world\World;

final class Main extends PluginBase implements Listener{

    private PluginConfig $pluginConfig;

    protected function onEnable() : void{
        $this->saveDefaultConfig();
        $reader = ConfigReader::fromConfig($this->getConfig());
        $this->pluginConfig = PluginConfig::fromReader($reader);
        $reader->logWarnings($this->getLogger());

        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    /** @priority HIGHEST */
    public function onBlockBreakEvent(BlockBreakEvent $event) : void{
        $player = $event->getPlayer();
        if(!$player->hasFiniteResources()){
            return;
        }

        $world = $player->getWorld();
        if($this->pluginConfig->isWorldDisabled($world->getFolderName())){
            return;
        }

        $dropVec = $event->getBlock()->getPosition()->add(0.5, 0, 0.5);

        $this->dropItems($player, $world, $dropVec, $event->getDrops());
        $event->setDrops([]);

        if($this->pluginConfig->experience){
            $this->dropXpOrbs($player, $world, $dropVec, $event->getXpDropAmount());
            $event->setXpDropAmount(0);
        }
    }

    /** @priority HIGHEST */
    public function onEntityDeathEvent(EntityDeathEvent $event) : void{
        $entity = $event->getEntity();
        $lastDamageEvent = $entity->getLastDamageCause();
        if(!($lastDamageEvent instanceof EntityDamageByEntityEvent)){
            return;
        }

        $player = $lastDamageEvent->getDamager();
        if(!($player instanceof Player)){
            return;
        }

        $world = $player->getWorld();
        if($this->pluginConfig->isWorldDisabled($world->getFolderName())){
            return;
        }

        $dropVec = $entity->getPosition()->asVector3();

        $this->dropItems($player, $world, $dropVec, $event->getDrops());
        $event->setDrops([]);

        if($this->pluginConfig->experience){
            $this->dropXpOrbs($player, $world, $dropVec, $event->getXpDropAmount());
            $event->setXpDropAmount(0);
        }
    }

    /** @param Item[] $items */
    private function dropItems(Player $owner, World $world, Vector3 $dropVec, array $items) : void{
        $delay = $this->pluginConfig->pickupDelay;
        foreach($items as $dropItem){
            // Others can not pick it up before the owner does
            $itemEntity = $world->dropItem($dropVec, $dropItem, null, max(20, $delay + 1));
            if($itemEntity === null){
                continue;
            }

            $this->getScheduler()->scheduleDelayedTask(new ClosureTask(
                function() use ($owner, $itemEntity) : void{
                    if($itemEntity->isClosed() || $owner->isClosed()){
                        return;
                    }

                    $itemEntity->setPickupDelay(0);
                    $itemEntity->onCollideWithPlayer($owner);
                }
            ), $delay);
        }
    }

    private function dropXpOrbs(Player $owner, World $world, Vector3 $dropVec, int $xp) : void{
        foreach($world->dropExperience($dropVec, $xp) as $xpEntity){
            $xpEntity->setTargetPlayer($owner);
            $this->getScheduler()->scheduleDelayedTask(new ClosureTask(
                function() use ($owner, $xpEntity) : void{
                    if($xpEntity->isClosed() || $owner->isClosed()){
                        return;
                    }

                    $xpEntity->setTargetPlayer($owner);
                }
            ), 20);
        }
    }
}
