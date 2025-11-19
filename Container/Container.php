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

use Zion\Foundation\Exception\InvalidServiceException;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com>
 */
class Container implements ContainerInterface
{
    use ServiceResolverTrait;

    private array $parameters = [];
    private array $aliases = [];
    private array $services = [];

    public function make(string $class, ?string $id = null): Service
    {
        $this->set($id ?? $class, $service = new Service($class, $id));

        return $service;
    }

    public function getParameter(string $id, mixed $default = null): mixed
    {
        return $this->parameters[$id] ?? $default;
    }

    public function setParameters(array $parameters): void
    {
        foreach ($parameters as $id => $value) {
            $this->setParameter($id, $value);
        }
    }

    public function setParameter(string $id, mixed $value): void
    {
        $this->parameters[$id] = $value;
    }

    public function hasParameter(string $id): bool
    {
        return isset($this->parameters[$id]);
    }

    /**
     * @throws InvalidServiceException
     */
    public function get(string $id): object
    {
        $id = $this->aliases[$id] ?? $id;

        if (!$this->has($id)) {
            throw new InvalidServiceException($id);
        }

        return $this->services[$id];
    }

    public function set(string $id, object $object): void
    {
        $this->services[$id] = $object;
    }

    public function has(string $id): bool
    {
        return isset($this->services[$id]);
    }

    public function getAliases(): array
    {
        return $this->aliases;
    }

    public function setAlias(string $alias, string $id): self
    {
        $this->aliases[$alias] = $id;

        return $this;
    }
}