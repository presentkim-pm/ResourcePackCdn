# Changelog

## 2.0.1 (2026-12-02)

### 🔧 Changes
- The CDN urls are filled in by [resourcepack-register](https://github.com/presentkim-pm/resourcepack-register) 2.2's
  `CdnUrlRegister` instead of a packet listener of this plugin. It still applies them last, to every listed pack, and
  stops when the plugin is disabled.

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x (1.0.1) is kept
on the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/ResourcePackCdn/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.
- The CDN url is now set on each `ResourcePackInfoEntry` of `ResourcePacksInfoPacket`, because BedrockProtocol 64 moved it
  from the packet's `cdnUrls` array into the entries (which are immutable, so the entries are rebuilt).

### 🔄 Changes
- `composer.json` added (Composer is only used for development and testing); `plugin.yml` has
  `src-namespace-prefix` and the source files are no longer nested in `src/kim/present/resourcepackcdn/`.
- Resource pack file names are percent-encoded in the CDN url.
- `CdnUrlBuilder` helper (url building and applying urls to pack entries) with PHPUnit tests.

### 🐛 Fixes
- With `remove_extension: true`, a pack path without an extension made the plugin cut the url at the last `.` of the whole
  url, i.e. inside the host (`https://cdn.example.com/pack` became `https://cdn.example`). The extension is now only
  removed from the file name.
- Non-string `base_url` / `base_dir` values in the config no longer cause a `TypeError`.
