# Preliminary repository audit

P means evidence found, F means absent. File presence alone is partial credit. Install and API claims need manual validation.

Package | Install instructions | Quick start | Config | API docs | Examples | Tests | CI | Changelog | License | Security | Contributing | Metadata
---|---|---|---|---|---|---|---|---|---|---|---|---
[drutogoti](https://github.com/imranbru99/laravel-speed-optimization-drutogoti/tree/6c5b4c94bf42e350d5b06c88736dcbf2b8e199f1) | P | F | P | F | F | P | F | F | P | F | F | P
[laravel-admin-panel](https://github.com/imranbru99/laravel-admin-panel/tree/b5c39918d7241ecb49986631b6a9a0bbd69000d7) | P | P | P | F | F | P | F | P | P | P | P | P
[laravel-ai-catalog](https://github.com/imranbru99/laravel-ai-catalog/tree/07b5783f3ec08ed61cad9c1ea3439ae9b4e15c25) | P | F | P | F | F | P | F | P | P | F | F | P
[laravel-ai-hub](https://github.com/imranbru99/laravel-ai-hub/tree/dc1c87043590ae6290274492e4aebec6b3f0d23e) | P | F | P | F | F | P | F | P | P | F | F | P
[laravel-ai-ocr](https://github.com/imranbru99/laravel-ai-ocr/tree/35d9c8c4e68c6dcebc5dff87ce7c24ef62c6bc65) | P | P | P | F | F | P | F | P | P | P | P | P
[laravel-attendance-hub](https://github.com/imranbru99/laravel-attendance-hub/tree/7bd5a7b4a9b27687e9c060a17544fe359d6ce74c) | P | F | P | F | F | P | F | P | P | P | P | P
[laravel-blueprint-studio](https://github.com/imranbru99/laravel-blueprint-studio/tree/591db1d779c74dfcb24b313581a377dc3b7fb206) | P | P | P | F | F | F | F | F | P | F | F | P
[laravel-filament-master](https://github.com/imranbru99/laravel-filament-master/tree/4b77a7d76b6c10d2bc1a5588e4eb380a5aebcd40) | P | F | P | F | F | P | F | F | P | F | F | P
[laravel-role-matrix](https://github.com/imranbru99/laravel-role-matrix/tree/e467cc46b275d2baa16bde435f1830587dd8b69b) | P | F | P | F | P | P | F | P | P | P | P | P
[laravel-unicode-pdf](https://github.com/imranbru99/laravel-unicode-pdf/tree/3dc97d3a6fdd0441ac41dce1a584d8a78b106c76) | P | P | P | F | F | P | F | P | P | P | P | P
[laravel-universal-slug](https://github.com/imranbru99/laravel-universal-slug/tree/9fdcf1659a514e94e7ac58b17ec783e73003fb7b) | P | P | P | F | F | P | F | F | P | F | F | P
[laravel-webshell](https://github.com/imranbru99/laravel-webshell/tree/d74d7f56f56a08b871eb53a4e91190782e4f80c0) | P | P | P | F | F | P | F | P | P | F | F | P
[tarikh](https://github.com/imranbru99/tarikh/tree/1482e83c71fd9b885e88e0db02dbab0dffd1a6fd) | P | P | F | F | F | P | F | F | P | F | F | P


## Laravel 13 dependency resolution

PHP 8.4.28, Laravel 13 skeleton manifest, independent Composer require runs with --no-plugins --no-scripts --no-install --no-interaction. No application boot or example testing. P0 resolve installation conflicts, P1 verify documented examples, P2 add community and release files.

### drutogoti

~~~
./composer.json has been updated
Running composer update imrandevbd/drutogoti
Loading composer repositories with package information
Updating dependencies
Your requirements could not be resolved to an installable set of packages.

  Problem 1
    - Root composer.json requires imrandevbd/drutogoti * -> satisfiable by imrandevbd/drutogoti[dev-main].
    - Root composer.json requires laravel/framework ^13.0 -> satisfiable by laravel/framework[v13.46.0, v13.47.0, v13.48.0, 13.x-dev].
    - Conclusion: don't install imrandevbd/drutogoti dev-main (conflict analysis result)

You can also try re-running composer require with an explicit version constraint, e.g. "composer require imrandevbd/drutogoti:*" to figure out if any version is installable, or "composer require imrandevbd/drutogoti:^2.1" if you know which you need.

Installation failed, reverting ./composer.json to its original content.
~~~
### laravel-admin-panel

~~~
./composer.json has been updated
Running composer update imrandevbd/laravel-admin-panel
Loading composer repositories with package information
Updating dependencies
Your requirements could not be resolved to an installable set of packages.

  Problem 1
    - Root composer.json requires imrandevbd/laravel-admin-panel * -> satisfiable by imrandevbd/laravel-admin-panel[dev-main].
    - Root composer.json requires laravel/framework ^13.0 -> satisfiable by laravel/framework[v13.46.0, v13.47.0, v13.48.0, 13.x-dev].
    - Conclusion: don't install imrandevbd/laravel-admin-panel dev-main (conflict analysis result)

You can also try re-running composer require with an explicit version constraint, e.g. "composer require imrandevbd/laravel-admin-panel:*" to figure out if any version is installable, or "composer require imrandevbd/laravel-admin-panel:^2.1" if you know which you need.

Installation failed, reverting ./composer.json to its original content.
~~~
### laravel-ai-catalog

Using version dev-main for imrandevbd/laravel-ai-catalog

### laravel-ai-hub

Using version ^1.7 for imrandevbd/laravel-ai-hub

### laravel-ai-ocr

Using version ^1.1 for imrandevbd/laravel-ai-ocr

### laravel-attendance-hub

~~~
./composer.json has been updated
Running composer update imrandevbd/laravel-attendance-hub
Loading composer repositories with package information
Updating dependencies
Your requirements could not be resolved to an installable set of packages.

  Problem 1
    - Root composer.json requires imrandevbd/laravel-attendance-hub * -> satisfiable by imrandevbd/laravel-attendance-hub[dev-main].
    - Root composer.json requires laravel/framework ^13.0 -> satisfiable by laravel/framework[v13.46.0, v13.47.0, v13.48.0, 13.x-dev].
    - Conclusion: don't install imrandevbd/laravel-attendance-hub dev-main (conflict analysis result)

You can also try re-running composer require with an explicit version constraint, e.g. "composer require imrandevbd/laravel-attendance-hub:*" to figure out if any version is installable, or "composer require imrandevbd/laravel-attendance-hub:^2.1" if you know which you need.

Installation failed, reverting ./composer.json to its original content.
~~~
### laravel-blueprint-studio

Using version dev-main for imrandevbd/laravel-blueprint-studio

### laravel-filament-master

Using version dev-main for imrandevbd/laravel-filament-master

### laravel-role-matrix

Using version ^1.1 for imrandevbd/laravel-role-matrix

### laravel-unicode-pdf

Using version dev-main for imrandevbd/laravel-unicode-pdf

### laravel-universal-slug

Using version dev-main for imrandevbd/laravel-universal-slug

### laravel-webshell

Using version ^1.0 for imrandevbd/laravel-webshell

### tarikh

Using version dev-main for imrandevbd/tarikh

