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

use ReflectionClass;
use ReflectionException;
use Zion\Foundation\Exception\InvalidServiceException;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com>
 */
trait ServiceResolverTrait
{
    /**
     * @throws ReflectionException|InvalidServiceException
     */
    protected function resolveServices(): void
    {
        foreach ($this->services as $service) {
            if (!is_a($service, Service::class)) {
                return;
            }

            $this->resolveService($service);
        }
    }

    /**
     * @throws ReflectionException|InvalidServiceException
     */
    protected function resolveService(Service $service): void
    {
        $arguments = $this->resolveServiceArguments($service->getArguments());

        foreach ($service->getAliases() as $alias) {
            $this->setAlias($alias, $service->getId());
        }

        $service->setArguments($arguments);

        $this->set(
            $service->getId(),
            new ReflectionClass($service->getClass())->newInstanceArgs($arguments)
        );
    }

    /**
     * @throws ReflectionException|InvalidServiceException
     */
    protected function resolveServiceArguments(array $arguments): array
    {
        foreach ($arguments as $i => $argument) {
            $arguments[$i] = $this->resolveServiceArgument($argument);
        }

        return $arguments;
    }

    /**
     * @throws ReflectionException|InvalidServiceException
     */
    protected function resolveServiceArgument(mixed $argument): mixed
    {
        if (is_array($argument)) {
            return $this->resolveServiceArguments($argument);
        }

        if (is_a($argument, Service::class)) {
            $this->resolveService($argument);

            $argument = $this->get($argument->getId());
        }

        return $argument;
    }
}