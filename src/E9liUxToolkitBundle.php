<?php

namespace E9li\UxToolkit;

use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class E9liUxToolkitBundle extends AbstractBundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function prependExtension(ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $root = $this->getPath();

        $container->prependExtensionConfig('twig', [
            'paths' => [
                $root.'/templates' => 'e9li',
            ],
        ]);

        $container->prependExtensionConfig('ux_icons', [
            'icon_sets' => [
                'e9li' => [
                    'path' => $root.'/icons',
                ],
            ],
        ]);

        $container->prependExtensionConfig('framework', [
            'translator' => [
                'paths' => [$root.'/translations'],
            ],
        ]);

        if ($this->isAssetMapperAvailable($container)) {
            $container->prependExtensionConfig('framework', [
                'asset_mapper' => [
                    'paths' => [
                        $root.'/assets' => '@e9li/ux-toolkit',
                    ],
                ],
            ]);
        }

        $enableFormTheme = false;
        foreach ($container->getExtensionConfig('e9li_ux_toolkit') as $config) {
            if ($config['form_theme'] ?? false) {
                $enableFormTheme = true;
            }
        }

        if ($enableFormTheme) {
            $container->prependExtensionConfig('twig', [
                'form_themes' => ['@e9li/form/e9li_theme.html.twig'],
            ]);
        }
    }

    public function loadExtension(array $config, ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $configurator->services()
            ->defaults()
                ->autowire()
                ->autoconfigure()
            ->load('E9li\\UxToolkit\\', __DIR__.'/')
            ->exclude([
                __DIR__.'/E9liUxToolkitBundle.php',
            ]);

        $container->setParameter('e9li_ux_toolkit.form_theme', $config['form_theme']);
    }

    public function configure(\Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->booleanNode('form_theme')
                    ->info('Apply the e9li form theme to every form. Leave this off when an app already has its own theme and opt in per form with twig form_theme.')
                    ->defaultFalse()
                ->end()
            ->end();
    }

    private function isAssetMapperAvailable(ContainerBuilder $container): bool
    {
        if (!interface_exists(AssetMapperInterface::class) || !$container->hasParameter('kernel.bundles_metadata')) {
            return false;
        }

        $bundles = $container->getParameter('kernel.bundles_metadata');

        return isset($bundles['FrameworkBundle'])
            && is_file($bundles['FrameworkBundle']['path'].'/Resources/config/asset_mapper.php');
    }
}
