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

namespace kim\present\resourcepackcdn;

use function explode;
use function implode;
use function pathinfo;
use function rawurlencode;
use function rtrim;
use function str_replace;
use function strlen;
use function substr;

use const PATHINFO_EXTENSION;

final class CdnUrlBuilder{

    private function __construct(){
        // NOOP: static helper
    }

    /**
     * Builds the CDN url of a pack from the CDN base url and the pack's path relative to the CDN base directory.
     * Each path segment is url-encoded, and the extension is only ever removed from the file name, never from the
     * host or a directory name of the base url.
     */
    public static function build(string $baseUrl, string $relativePath, bool $removeExtension) : string{
        $relativePath = str_replace("\\", "/", $relativePath);
        if($removeExtension){
            $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
            if($extension !== ""){
                $relativePath = substr($relativePath, 0, -(strlen($extension) + 1));
            }
        }

        $segments = [];
        foreach(explode("/", $relativePath) as $segment){
            $segments[] = rawurlencode($segment);
        }
        return rtrim($baseUrl, "/") . "/" . implode("/", $segments);
    }

}
