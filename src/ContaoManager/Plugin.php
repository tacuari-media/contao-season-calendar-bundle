<?php

namespace Tacuarimedia\SeasonCalendarBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Tacuarimedia\SeasonCalendarBundle\SeasonCalendarBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(SeasonCalendarBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}