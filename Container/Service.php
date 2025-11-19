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
final class Service
{
    private string $id;
    private array $aliases = [];
    private array $arguments = [];

    public function __construct(private string $class, ?string $id = null)
    {
        $this->id = $id ?? $class;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getClass(): string
    {
        return $this->class;
    }

    public function setClass(string $class): self
    {
        $this->class = $class;

        return $this;
    }

    public function getAliases(): array
    {
        return $this->aliases;
    }

    public function addAlias(string $alias): self
    {
        $this->aliases = array_unique(array_merge($this->aliases, [$alias]));

        return $this;
    }

    public function getArguments(): array
    {
        return $this->arguments;
    }

    public function setArguments(array $arguments): self
    {
        $this->arguments = $arguments;

        return $this;
    }

    public function setArgument(int $at, mixed $argument): self
    {
        $this->arguments[$at] = $argument;

        return $this;
    }
}