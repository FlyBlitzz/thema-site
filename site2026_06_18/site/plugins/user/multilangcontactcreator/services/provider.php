<?php
/**
 * @package     Joomla.Plugin
 * @subpackage  User.multilangcontactcreator
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Joomla\Plugin\User\MultilangContactCreator\Extension\MultilangContactCreator;

return new class implements ServiceProviderInterface
{
    /**
     * Registers the service provider with a DI container.
     *
     * @param   Container  $container  The DI container.
     *
     * @return  void
     */
    public function register(Container $container)
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new MultilangContactCreator(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('user', 'multilangcontactcreator')
                );
                
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};