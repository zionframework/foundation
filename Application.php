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

namespace Zion\Foundation;

use ErrorException;
use Exception;
use ReflectionClass;
use Throwable;
use Zion\Foundation\Container\Container;
use Zion\Foundation\Exception\ApplicationException;
use Zion\Foundation\Exception\InvalidServiceProviderException;
use Zion\Foundation\Provider\ServiceProvider;
use Zion\Http\Exception\HttpException;
use Zion\Http\Request;
use Zion\Http\Response;

/**
 * @author Georgijs Kļaviņš <georgijs.klavins@gmail.com
 */
abstract class Application extends Container
{
    private string $rootPath;
    private string $cachePath;

    /**
     * @throws Exception
     */
    public function __construct(string $rootPath)
    {
        set_exception_handler([$this, 'handleException']);
        set_error_handler([$this, 'handleError']);

        $this->boot($rootPath);
    }

    /**
     * @throws Exception
     */
    protected function boot(string $rootPath): void
    {
        $this->rootPath  = path($rootPath);
        $this->cachePath = path($this->rootPath . '/var/cache');

        if (!is_dir($this->cachePath)) {
            mkdir($this->cachePath, 0777, true);
        }

        $this->loadEnvVars($rootPath);
        $this->loadConfig();

        $providers = $this->getParameter('providers', []);

        foreach ($providers as $i => $provider) {
            if (!is_a($provider, ServiceProvider::class, true)) {
                throw new InvalidServiceProviderException(
                    sprintf('Class "%s" must be an instance of "%s".', $provider, ServiceProvider::class)
                );
            }

            $providers[$i] = new ReflectionClass($provider)->newInstance($this);
            $providers[$i]->configure();
        }

        $this->resolveServices();

        foreach ($providers as $provider) {
            $provider->boot();
        }
    }

    /**
     * @throws ApplicationException
     */
    private function loadEnvVars(string $rootPath): void
    {
        $envPath = path($rootPath . '/.env');

        if (!file_exists($envPath)) {
            return;
        }

        if (false === ($file = fopen($envPath, 'r'))) {
            throw new ApplicationException('Unable to load environment variables.');
        }

        while ($line = fgets($file)) {
            $line = trim($line);

            if (0 === strlen($line) || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            if (false === putenv($line)) {
                throw new ApplicationException('Unable to parse environment variables.');
            }
        }
    }

    private function loadConfig(): void
    {
        $parameters = require $this->configPath ?? path($this->rootPath . '/config/parameters.php');

        foreach ($parameters as $id => $value) {
            $this->setParameter($id, $value);
        }
    }

    public function getCachePath(): string
    {
        return $this->cachePath;
    }

    abstract public function run(Request $request): void;

    /**
     * @throws Throwable
     */
    public function handleException(Throwable $exception): void
    {
        $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;

        if ($exception instanceof HttpException) {
            $statusCode = $exception->getStatusCode();
        }

        $offset  = 3;
        $context = [
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ];

        $trace = array_merge([$context], $exception->getTrace());

        foreach ($trace as $i => $context) {
            if (!isset($context['line'])) {
                continue;
            }

            $context['line']--;

            $lines  = file($context['file'], FILE_IGNORE_NEW_LINES);
            $start  = max(0, $context['line'] - $offset);
            $length = ($offset * 2) + 1;
            $lines  = array_slice($lines, $start, $length, true);

            $trace[$i] = array_merge($context, ['lines' => $lines]);
        }

        ob_start();
        extract([
            'class' => $exception::class,
            'short_class' => basename($exception::class),
            'exception' => $exception,
            'trace' => $trace,
        ]);

        require path(__DIR__ . '/Exception/views/exception.php');

        $response = new Response(ob_get_clean(), $statusCode);
        $response->send();
    }

    /**
     * @throws ErrorException
     */
    public function handleError(int $code, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $code)) {
            return false;
        }

        throw new ErrorException($message, $code, -1, $file, $line);
    }

    public function getRootPath(): string
    {
        return $this->rootPath;
    }
}
