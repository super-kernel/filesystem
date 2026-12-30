<?php

declare(strict_types=1);

namespace SuperKernel\Filesystem\Constants;

/**
 * The kind of an entry that DirectoryResource yields; a symbolic link is a Link, not its target's kind.
 */
enum DirectoryEntryType: string
{
    case Directory = 'directory';
    case File = 'file';
    case Link = 'link';
    case Other = 'other';
}
