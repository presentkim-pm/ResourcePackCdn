<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <img src="https://raw.githubusercontent.com/presentkim-pm/ResourcePackCdn/main/assets/icon.png" alt="Logo" width="80" height="80">
  <h3>ResourcePackCdn</h3>
  <p align="center">
    A plugin that automatically links resource packs to CDN urls!

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

- **What it does**
  - Links the resource packs in your server's resource pack folder to CDN urls, so clients download them from your CDN
    instead of from the (very slow) built-in resource pack transfer.
  - Does nothing to the packs themselves: it only fills in the CDN url of the packs that live under the configured
    directory.
- **Why it exists**
  - Bedrock clients can download a resource pack from an external URL, and some servers already use their
    resource pack folder as the document root of a CDN. This plugin saves you from setting up a CDN url for each pack.

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`),
    which uses BedrockProtocol 64 (Bedrock `1.26.60`).
  - PHP `8.4` or higher.
- **Installation**
  - Download `ResourcePackCdn.phar` from [GitHub Releases][releases-url] and place it into your server's `plugins` directory.
  - Restart the server; the plugin will load automatically according to `plugin.yml`.
- **Old versions**
  - The version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) `5.x` (PHP 8.1+, distributed
    through Poggit) is kept on the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/ResourcePackCdn/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

---

### Configuration

`config.yml`:

```yaml
# The base url of the resource pack cdn
base_url: "https://cdn.example.com/"

# The directory where the resource packs are stored
base_dir: "./resource_packs"

# Whether to remove the extension from the resource pack file name
remove_extension: false
```

- `base_url` : The base url of the resource pack cdn.
  It must be a valid public url, not something like `localhost`, because it is opened by the players' clients.
- `base_dir` : The directory where the resource packs are stored, relative to the server directory.
  This plugin does not register the resource packs to the server, it only links the packs that are already registered
  and located under this directory.
- `remove_extension` : Whether to remove the extension from the resource pack file name in the url.
  Use it if your CDN server omits the file extension, e.g. [alvin's 'ResourcePackCDN'](https://github.com/alvin-pm-pl/ResourcePackCDN).

Each path segment of the url is percent-encoded, so pack files with spaces or non-ASCII characters in their names work.

> If you want to set up a separate CDN url for each resource pack,
> use [alvin's 'Remote Resource Pack'](https://github.com/alvin-pm-pl/RemoteResourcePack)

---

### License

Distributed under the **LGPL 3.0**. See [LICENSE][license-url] for more information

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/ResourcePackCdn?display_name=tag&style=for-the-badge&label=VERSION

[release-badge]: https://img.shields.io/github/downloads/presentkim-pm/ResourcePackCdn/total?style=for-the-badge&label=GITHUB%20

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/ResourcePackCdn.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/ResourcePackCdn.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/ResourcePackCdn/stargazers

[releases-url]: https://github.com/presentkim-pm/ResourcePackCdn/releases

[issues-url]: https://github.com/presentkim-pm/ResourcePackCdn/issues

[license-url]: https://github.com/presentkim-pm/ResourcePackCdn/blob/main/LICENSE

[project-icon]: https://raw.githubusercontent.com/presentkim-pm/ResourcePackCdn/main/assets/icon.png
