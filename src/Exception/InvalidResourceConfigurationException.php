<?php

declare(strict_types=1);

namespace SuperKernel\Filesystem\Exception;

use InvalidArgumentException;

/**
 * Raised when a resource is created with an empty or NUL-containing location or description, or a chunk size below one.
 */
final class InvalidResourceConfigurationException extends InvalidArgumentException implements FilesystemExceptionInterface
{
}
