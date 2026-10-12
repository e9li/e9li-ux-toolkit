<?php

namespace E9li\UxToolkit;

use E9li\UxToolkit\Form\Extension\FormTypeExtension;
use E9li\UxToolkit\Twig\Extension\UiExtension;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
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

        // Form themes must be prepended here: TwigBundle processes its config
        // before this bundle's loadExtension() runs, so prepending from
        // loadExtension() would arrive too late.
        foreach ($container->getExtensionConfig('e9li_ux_toolkit') as $config) {
            if ($config['form_theme'] ?? false) {
                $container->prependExtensionConfig('twig', [
                    'form_themes' => ['@e9li/form/e9li_theme.html.twig'],
                ]);
                break;
            }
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
                __DIR__.'/Form/SearchableChoiceExtension.php',
            ]);

        $container->getDefinition(FormTypeExtension::class)
            ->setArgument('$defaultSize', $config['default_size']);

        $container->getDefinition(UiExtension::class)
            ->setArgument('$locale', $config['locale']);
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->booleanNode('form_theme')
                    ->info('Apply the e9li form theme to every form. Leave this off when an app already has its own theme and opt in per form with the Twig form_theme tag.')
                    ->defaultFalse()
                ->end()
                ->enumNode('default_size')
                    ->info('Default control size for form fields rendered by the e9li form theme. Override per field with the "e9li_size" option.')
                    ->values(['sm', 'md', 'lg'])
                    ->defaultValue('md')
                ->end()
                ->scalarNode('locale')
                    ->info('Locale used by the datepicker and timepicker controls. Defaults to the request locale when null.')
                    ->defaultNull()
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
