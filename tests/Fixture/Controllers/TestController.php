<?php

namespace Zapheus\Bridge\Laravel\Fixture\Controllers;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class TestController
{
    /**
     * @var \Zapheus\Bridge\Laravel\Fixture\Controllers\FoodController
     */
    protected $food;

    /**
     * Initializes the controller instance.
     *
     * @param \Zapheus\Bridge\Laravel\Fixture\Controllers\FoodController $food
     */
    public function __construct(FoodController $food)
    {
        $this->food = $food;
    }
}
