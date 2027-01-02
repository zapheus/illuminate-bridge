<?php

namespace Zapheus\Bridge\Laravel\Fixture\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class FoodServiceProvider extends ServiceProvider
{
    /**
     * Registers the service provider.
     *
     * @return void
     */
    public function register()
    {
        $food = 'Zapheus\Bridge\Laravel\Fixture\Controllers\FoodController';

        $this->app->bind('food', $food);
    }
}
