# Changelog

## 2.1.0 (2026-12-03)

### ✨ Features
- `config.yml` with `disabled-worlds`, `pickup-delay`, `experience`, `max-distance`, `player-toggle` and
  `feedback-sound`.
- `/autopickup [on|off]` (alias `/ap`, permission `visibleautopickup.command`) lets each player turn automatic pickup
  off for themselves. It is only registered when `player-toggle` is `true` (default `false`), and the choices are saved
  in `players.yml`.
- Messages, command descriptions and the libcommand messages are translated per player (English, Korean), with an action
  bar message and a toggle sound.

### 🐛 Fixes
- The items stay on the ground as usual when the owner is in another world or farther than `max-distance` at pickup
  time, instead of being pulled across worlds.
- A mob kill only counts when the killer is near the mob, and its loot is dropped in the world of the mob.

### 🔄 Changes
- The plugin data folder is no longer erased, and [presentkim/remove-plugin-data-folder](https://packagist.org/packages/presentkim/remove-plugin-data-folder)
  is not bundled anymore.

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/visibleautopickup/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.

### 🔄 Changes
- Bundles [presentkim/remove-plugin-data-folder](https://packagist.org/packages/presentkim/remove-plugin-data-folder) `^2.0` through Composer instead of the Poggit virion.
- `composer.json` added (Composer is only used for development, testing and bundling libraries); `plugin.yml` has
  `src-namespace-prefix`, and the source files moved from `src/kim/present/visibleautopickup/` to `src/`.

### 🐛 Fixes
- The delayed XP orb priority task did not check whether the owner player was already closed.
