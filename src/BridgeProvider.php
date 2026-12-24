<?php

namespace Zapheus\Bridge\Illuminate;

use Illuminate\Config\Repository;
use Illuminate\Container\Container as IlluminateContainer;
use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Provider\Provider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BridgeProvider implements Provider
{
    const CONTAINER = 'Illuminate\Container\Container';

    const LOADER = 'Illuminate\Config\LoaderInterface';

    /**
     * @var string[]
     */
    protected $items;

    /**
     * Initializes the provider instance.
     *
     * @param string[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * Registers the bindings in the container.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Zapheus\Contract\Container\Writable
     */
    public function register(Writable $container)
    {
        $illuminate = $this->container($container);

        foreach ($this->items as $item)
        {
            /** @var \Illuminate\Support\ServiceProvider */
            $provider = new $item($illuminate);

            $exists = method_exists($provider, 'boot');

            $provider->register();

            $exists === true && $provider->boot();
        }

        $container->set(self::CONTAINER, $illuminate);

        return $container;
    }

    /**
     * Returns a \Illuminate\Container\Container instance.
     *
     * @param \Zapheus\Contract\Container\Writable $container
     *
     * @return \Illuminate\Container\Container
     */
    protected function container(Writable $container)
    {
        $laravel = new IlluminateContainer;

        if (interface_exists(self::LOADER) === false)
        {
            /** @var \Zapheus\Contract\Provider\Config */
            $config = $container->get(self::CONFIG);

            /** @var array<string, mixed> */
            $items = $config->get('illuminate', array());

            $laravel['config'] = new Repository($items);
        }

        return $laravel;
    }
}
