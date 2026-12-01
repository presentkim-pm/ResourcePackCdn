<?php

declare(strict_types=1);

namespace kim\present\resourcepackcdn\tests;

use kim\present\resourcepackcdn\CdnUrlBuilder;
use PHPUnit\Framework\TestCase;

final class CdnUrlBuilderTest extends TestCase{

    public function testBuildKeepsExtension() : void{
        self::assertSame("https://cdn.example.com/pack.zip", CdnUrlBuilder::build("https://cdn.example.com/", "pack.zip", false));
        self::assertSame("https://cdn.example.com/a/b/pack.mcpack", CdnUrlBuilder::build("https://cdn.example.com", "a/b/pack.mcpack", false));
    }

    public function testBuildRemovesOnlyTheFileExtension() : void{
        self::assertSame("https://cdn.example.com/pack", CdnUrlBuilder::build("https://cdn.example.com/", "pack.zip", true));
        self::assertSame("https://cdn.example.com/dir.v2/pack.v1", CdnUrlBuilder::build("https://cdn.example.com/", "dir.v2/pack.v1.zip", true));
    }

    public function testBuildNeverTouchesTheBaseUrlWhenThereIsNoExtension() : void{
        // The previous implementation cut the url at the last dot of the whole url, which is the host here
        self::assertSame("https://cdn.example.com/pack", CdnUrlBuilder::build("https://cdn.example.com/", "pack", true));
    }

    public function testBuildEncodesSegments() : void{
        self::assertSame("https://cdn.example.com/my%20packs/%ED%8C%A9.zip", CdnUrlBuilder::build("https://cdn.example.com/", "my packs/팩.zip", false));
    }

}
