<?php

declare(strict_types=1);

namespace SuperKernel\Filesystem\Exception;

use RuntimeException;

/**
 * Raised while a resource is read, when its source cannot be opened or read.
 */
final class ResourceReadException extends RuntimeException implements FilesystemExceptionInterface
{
}
