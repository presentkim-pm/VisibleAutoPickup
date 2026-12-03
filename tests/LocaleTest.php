<?php


declare(strict_types=1);

namespace kim\present\visibleautopickup\tests;

use kim\present\visibleautopickup\PickupPreferences;
use PHPUnit\Framework\TestCase;

final class LocaleTest extends TestCase{

    /** @return array<string, string> key => value of the locale file */
    private static function load(string $language) : array{
        $lines = file(dirname(__DIR__) . "/resources/locale/$language.ini", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        self::assertIsArray($lines);

        $messages = [];
        foreach($lines as $line){
            if(str_starts_with($line, ";")){
                continue;
            }
            [$key, $value] = explode(" = ", $line, 2);
            $messages[$key] = $value;
        }
        return $messages;
    }

    public function testEveryLanguageHasTheSameKeys() : void{
        self::assertSame(array_keys(self::load("eng")), array_keys(self::load("kor")));
    }

    public function testMessagesUsedByThePlugin() : void{
        $messages = self::load("eng");
        foreach(["visibleautopickup.enabled", "visibleautopickup.disabled", "commands.autopickup.description"] as $key){
            self::assertArrayHasKey($key, $messages);
        }
    }

    public function testPlayerKey() : void{
        self::assertSame("1234567890", PickupPreferences::keyOf("1234567890", "Steve"));
        self::assertSame("steve", PickupPreferences::keyOf("", "Steve"));
    }
}
