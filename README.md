# Laravel Service Provider Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts [Laravel Service Providers](https://laravel.com/docs/providers) to [Zapheus](https://roug.in/zapheus) providers.

## Installation

Install `Illuminate Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/illuminate-bridge
```

## Basic usage

``` php
use Acme\Providers\AuthServiceProvider;
use Acme\Providers\RoleServiceProvider;
use Zapheus\Bridge\Illuminate\BridgeProvider;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

// Add the service providers to the bridge ---
$items = array(AuthServiceProvider::class);

$items[] = RoleServiceProvider::class;

$provider = new BridgeProvider($items);
// -------------------------------------------

// Initialize the config and container ----
$config = new Config;

$app = new Container;

$app->set(BridgeProvider::CONFIG, $config);

$app = $provider->register($app);
// ----------------------------------------

$illuminate = $app->get(BridgeProvider::CONTAINER);
```

The `Config` instance stores any `illuminate` settings that `BridgeProvider` copies into an `Illuminate\Config\Repository` bound as `config` in the container:

``` php
// ...

$name = 'illuminate.app.name';

$config = new Config;

$config->set($name, 'My App');

$app->set(BridgeProvider::CONFIG, $config);
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/illuminate-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/illuminate-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/illuminate-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/illuminate-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/illuminate-bridge/actions
[link-changelog]: https://github.com/zapheus/illuminate-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/illuminate-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/illuminate-bridge
[link-downloads]: https://packagist.org/packages/zapheus/illuminate-bridge
[link-license]: https://github.com/zapheus/illuminate-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/illuminate-bridge
