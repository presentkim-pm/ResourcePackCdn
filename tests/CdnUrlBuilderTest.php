<?php

declare(strict_types=1);

namespace kim\present\resourcepackcdn\tests;

use kim\present\resourcepackcdn\CdnUrlBuilder;
use PHPUnit\Framework\TestCase;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;
use Ramsey\Uuid\Uuid;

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

    public function testApplyToFillsMatchingEntriesOnly() : void{
        $matching = new ResourcePackInfoEntry(Uuid::fromString("11111111-1111-4111-8111-111111111111"), "1.0.0", 10, "key", "", "content");
        $otherVersion = new ResourcePackInfoEntry(Uuid::fromString("11111111-1111-4111-8111-111111111111"), "2.0.0", 10);
        $unknown = new ResourcePackInfoEntry(Uuid::fromString("22222222-2222-4222-8222-222222222222"), "1.0.0", 10);
        $alreadyHasCdn = new ResourcePackInfoEntry(Uuid::fromString("33333333-3333-4333-8333-333333333333"), "1.0.0", 10, cdnUrl: "https://other.example/p.zip");

        $cdnUrls = [
            CdnUrlBuilder::keyOf("11111111-1111-4111-8111-111111111111", "1.0.0") => "https://cdn.example.com/a.zip",
            CdnUrlBuilder::keyOf("33333333-3333-4333-8333-333333333333", "1.0.0") => "https://cdn.example.com/c.zip",
        ];
        $result = CdnUrlBuilder::applyTo($cdnUrls, [$matching, $otherVersion, $unknown, $alreadyHasCdn]);

        self::assertCount(4, $result);
        self::assertSame("https://cdn.example.com/a.zip", $result[0]->getCdnUrl());
        self::assertSame("key", $result[0]->getEncryptionKey());
        self::assertSame("content", $result[0]->getContentId());
        self::assertSame(10, $result[0]->getSizeBytes());
        self::assertSame($otherVersion, $result[1]);
        self::assertSame($unknown, $result[2]);
        self::assertSame("https://other.example/p.zip", $result[3]->getCdnUrl());
    }
}
