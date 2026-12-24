<?php

namespace Zapheus\Bridge\Illuminate;

use Zapheus\Container\Container;
use Zapheus\Provider\Config;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProviderTest extends Testcase
{
    const ERROR_PROVIDER = 'Zapheus\Bridge\Illuminate\Fixture\Providers\ErrorServiceProvider';

    const FOOD_CONTROLLER = 'Zapheus\Bridge\Illuminate\Fixture\Controllers\FoodController';

    const FOOD_PROVIDER = 'Zapheus\Bridge\Illuminate\Fixture\Providers\FoodServiceProvider';

    const TEST_CONTROLLER = 'Zapheus\Bridge\Illuminate\Fixture\Controllers\TestController';

    const TEST_PROVIDER = 'Zapheus\Bridge\Illuminate\Fixture\Providers\TestServiceProvider';

    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $app;

    /**
     * @var \Zapheus\Contract\Provider\Provider
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_controller_is_resolved()
    {
        $app = $this->self->register($this->app);

        /** @var \Illuminate\Container\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        $expect = self::TEST_CONTROLLER;

        $actual = $app->make('test');

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_food_controller_is_resolved()
    {
        $app = $this->self->register($this->app);

        /** @var \Illuminate\Container\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        $expect = self::FOOD_CONTROLLER;

        $actual = $app->make('food');

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_provider_throws()
    {
        $exception = 'RuntimeException';

        $this->doExpectException($exception);

        $items = array(self::ERROR_PROVIDER);

        $self = new BridgeProvider($items);

        $self->register($this->app);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->app = new Container;

        $config = new Config;

        $this->app->set(BridgeProvider::CONFIG, $config);

        $items = array(self::FOOD_PROVIDER, self::TEST_PROVIDER);

        $this->self = new BridgeProvider($items);
    }
}
