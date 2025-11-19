<?php

/*
 * This file is part of the Zion PHP Framework.
 *
 * (c) Georgijs Kļaviņš <georgijs.klavins@gmail.com
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Zion\Foundation\Provider;

use Zion\Foundation\Application;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com>
 */
abstract class ServiceProvider
{
    public function __construct(protected Application $app)
    {
    }

    public function configure(): void
    {
    }

    public function boot(): void
    {
    }
}