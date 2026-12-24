<?php

namespace Zapheus\Bridge\Illuminate;

use Illuminate\Contracts\View\Factory;
use Zapheus\Contract\Renderer\Renderer;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BladeRenderer implements Renderer
{
    /**
     * @var \Illuminate\Contracts\View\Factory
     */
    protected $factory;

    /**
     * Initializes the renderer instance.
     *
     * @param \Illuminate\Contracts\View\Factory $factory
     */
    public function __construct(Factory $factory)
    {
        $this->factory = $factory;
    }

    /**
     * Renders a template.
     *
     * @param string               $template
     * @param array<string, mixed> $data
     *
     * @return string
     */
    public function render($template, array $data = array())
    {
        return $this->factory->make($template, $data)->render();
    }
}
