<?php


declare(strict_types=1);

namespace kim\present\visibleautopickup\tests;

use kim\present\configreader\ConfigReader;
use kim\present\visibleautopickup\PluginConfig;
use PHPUnit\Framework\TestCase;

final class PluginConfigTest extends TestCase{

    public function testDefaults() : void{
        $config = PluginConfig::fromReader(ConfigReader::fromArray([]));

        self::assertSame(10, $config->pickupDelay);
        self::assertTrue($config->experience);
        self::assertSame(16.0, $config->maxDistance);
        self::assertFalse($config->playerToggle);
        self::assertTrue($config->feedbackSound);
        self::assertFalse($config->isWorldDisabled("world"));
    }

    public function testValues() : void{
        $reader = ConfigReader::fromArray([
            "disabled-worlds" => ["lobby", "minigame"],
            "pickup-delay" => 1.5,
            "experience" => false,
            "max-distance" => 8,
            "player-toggle" => true,
            "feedback-sound" => false
        ]);
        $config = PluginConfig::fromReader($reader);

        self::assertSame([], $reader->getWarnings());
        self::assertSame(30, $config->pickupDelay);
        self::assertFalse($config->experience);
        self::assertSame(8.0, $config->maxDistance);
        self::assertTrue($config->playerToggle);
        self::assertFalse($config->feedbackSound);
        self::assertTrue($config->isWorldDisabled("lobby"));
        self::assertTrue($config->isWorldDisabled("minigame"));
        self::assertFalse($config->isWorldDisabled("world"));
    }

    public function testInvalidValuesFallBackWithWarnings() : void{
        $reader = ConfigReader::fromArray(["pickup-delay" => "soon", "experience" => "maybe"]);
        $config = PluginConfig::fromReader($reader);

        self::assertSame(10, $config->pickupDelay);
        self::assertTrue($config->experience);
        self::assertCount(2, $reader->getWarnings());
    }
}
