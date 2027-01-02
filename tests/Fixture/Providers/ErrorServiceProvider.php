<?php

namespace Zapheus\Bridge\Laravel\Fixture\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ErrorServiceProvider extends ServiceProvider
{
    /**
     * Registers the service provider.
     *
     * @return void
     * @throws \RuntimeException
     */
    public function register()
    {
        throw new \RuntimeException('Something went wrong');
    }
}
