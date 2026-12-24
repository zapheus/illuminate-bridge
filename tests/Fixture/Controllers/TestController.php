<?php

namespace Zapheus\Bridge\Illuminate\Fixture\Controllers;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class TestController
{
    /**
     * @var \Zapheus\Bridge\Illuminate\Fixture\Controllers\FoodController
     */
    protected $food;

    /**
     * Initializes the controller instance.
     *
     * @param \Zapheus\Bridge\Illuminate\Fixture\Controllers\FoodController $food
     */
    public function __construct(FoodController $food)
    {
        $this->food = $food;
    }
}
