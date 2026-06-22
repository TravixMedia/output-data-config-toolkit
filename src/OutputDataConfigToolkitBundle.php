<?php

/**
 * This source file is available under the terms of the
 * Pimcore Open Core License (POCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (https://www.pimcore.com)
 *  @license    Pimcore Open Core License (POCL)
 */

namespace OutputDataConfigToolkitBundle;

use OutputDataConfigToolkitBundle\DependencyInjection\OutputDataConfigToolkitExtension;
use OutputDataConfigToolkitBundle\Tools\Installer;
use Pimcore\Extension\Bundle\AbstractPimcoreBundle;
use Pimcore\Extension\Bundle\Traits\PackageVersionTrait;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

/**
 * @deprecated version 6.2 — classic-UI is gone; this fork keeps the bundle
 * loadable on Pimcore 2026.x so the PHP API (Service, OutputDefinition,
 * operators/values, Dao) remains usable via composer autoload. The CSS/JS
 * paths and the PimcoreBundleAdminClassicInterface were removed because
 * BundleAdminClassicTrait was deleted with the classic-backend sundown.
 */
class OutputDataConfigToolkitBundle extends AbstractPimcoreBundle
{
    use PackageVersionTrait;

    public function __construct()
    {
        trigger_deprecation(
            'pimcore/output-data-config-toolkit-bundle',
            '6.2',
            'The OutputDataConfigToolkitBundle is deprecated and will be discontinued with Pimcore Studio.'
        );
    }

    protected function getComposerPackageName(): string
    {
        return 'pimcore/output-data-config-toolkit-bundle';
    }

    public function getContainerExtension(): ExtensionInterface
    {
        return new OutputDataConfigToolkitExtension();
    }

    public function getInstaller(): Installer
    {
        return new Installer();
    }
}
