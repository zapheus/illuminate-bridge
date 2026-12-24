<?php

namespace Zapheus\Bridge\Illuminate;

use Zapheus\Container\Container;
use Zapheus\Provider\Config;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class BladeRendererTest extends Testcase
{
    /**
     * @var \Zapheus\Contract\Renderer\Renderer
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_template_is_rendered()
    {
        $data = array('name' => 'Maximus Decimus Meridius');

        $expect = 'Hello world, Maximus Decimus Meridius';

        $actual = $this->self->render('Sample', $data);

        $this->assertEquals($expect, $actual);
    }

    /**
     * Returns a Config instance.
     *
     * @return \Zapheus\Contract\Provider\Config
     */
    protected function config()
    {
        $path = __DIR__ . '/Fixture/Illuminate';

        $config = new Config;

        $filesystems = require $path . '/Filesystems.php';

        $view = require $path . '/View.php';

        $config->set('illuminate.filesystems', $filesystems);

        return $config->set('illuminate.view', $view);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $message = 'Illuminate View not yet installed';

        $items = array(BridgeProvider::CONFIG => $this->config());

        $app = new Container($items);

        $items = array('Illuminate\Events\EventServiceProvider');

        $items[] = 'Illuminate\Filesystem\FilesystemServiceProvider';

        $items[] = 'Illuminate\View\ViewServiceProvider';

        if (! class_exists(end($items)))
        {
            $this->markTestSkipped($message);
        }

        $provider = new BridgeProvider($items);

        $app = $provider->register($app);

        /** @var \Illuminate\Container\Container */
        $app = $app->get(BridgeProvider::CONTAINER);

        /** @var \Illuminate\Contracts\View\Factory */
        $view = $app->make('view');

        $this->self = new BladeRenderer($view);
    }
}
