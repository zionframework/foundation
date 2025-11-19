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

namespace Zion\Foundation\Collection;

use ArrayAccess;
use Countable;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com
 */
class Collection implements ArrayAccess, Countable
{
    public function __construct(protected array $elements = [])
    {
    }

    public function all(): array
    {
        return $this->elements;
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->has($offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->get($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->set($offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->remove($offset);
    }

    public function has(string $key): bool
    {
        return isset($this->elements[$key]);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->elements[$key] ?? $default;
    }

    public function set(string $name, mixed $value = null): self
    {
        $this->elements[$name] = $value;

        return $this;
    }

    public function remove(string $key): void
    {
        unset($this->elements[$key]);
    }

    public function count(): int
    {
        return count($this->elements);
    }
}