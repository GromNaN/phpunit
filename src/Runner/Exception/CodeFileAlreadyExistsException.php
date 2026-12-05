<?php declare(strict_types=1);
/*
 * This file is part of PHPUnit.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\Runner\Exception;

use function sprintf;
use PHPUnit\Runner\Exception;
use RuntimeException;

final class CodeFileAlreadyExistsException extends RuntimeException implements Exception
{
    public function __construct(string $file)
    {
        parent::__construct(
            sprintf(
                'The file "%s" already exists: PHPUnit does not overwrite it, because it may belong to the project the PHPT test belongs to',
                $file,
            ),
        );
    }
}
