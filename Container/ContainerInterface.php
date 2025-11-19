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

namespace Zion\Foundation\Container;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com>
 */
interface ContainerInterface
{
    public function get(string $id): object;

    public function set(string $id, object $object): void;

    public function has(string $id): bool;
}