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

namespace Zion\Foundation\Exception;

use Exception;
use Throwable;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com>
 */
class InvalidServiceException extends Exception
{
    public function __construct(string $id, ?Throwable $previous = null)
    {
        $message = sprintf('Service "%s" does not exist.', $id);

        parent::__construct($message, 0, $previous);
    }
}