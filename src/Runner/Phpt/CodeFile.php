<?php declare(strict_types=1);
/*
 * This file is part of PHPUnit.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\Runner\Phpt;

use const DIRECTORY_SEPARATOR;
use function basename;
use function dirname;
use function file_exists;
use function file_put_contents;
use function unlink;
use PHPUnit\Runner\FileCannotBeWrittenException;

/**
 * The file the code of a section of a PHPT test is written to and executed
 * from.
 *
 * run-tests.php of php-src writes that file next to the PHPT file, using the
 * name of the PHPT file with its "phpt" suffix replaced by "php": the code of
 * a test named "example.phpt" is executed from "example.php". A test
 * therefore sees the path of that file as its __FILE__ and the directory of
 * the PHPT file as its __DIR__, and a file that is required with a path
 * relative to that directory is found.
 *
 * The file is written to the directory of the PHPT file for the same reason:
 * the code has to see that directory as its __DIR__.
 *
 * @no-named-arguments Parameter names are not covered by the backward compatibility promise for PHPUnit
 *
 * @internal This class is not covered by the backward compatibility promise for PHPUnit
 */
final readonly class CodeFile
{
    /**
     * @var non-empty-string
     */
    private string $path;

    /**
     * The file the code of the --FILE-- section of the PHPT file is written to.
     *
     * @param non-empty-string $phptFile
     */
    public static function forFileSection(string $phptFile): self
    {
        return self::forPhptFile($phptFile, 'php');
    }

    /**
     * The file the code of the --SKIPIF-- section of the PHPT file is written to.
     *
     * @param non-empty-string $phptFile
     */
    public static function forSkipIfSection(string $phptFile): self
    {
        return self::forPhptFile($phptFile, 'skip.php');
    }

    /**
     * The file the code of the --CLEAN-- section of the PHPT file is written to.
     *
     * @param non-empty-string $phptFile
     */
    public static function forCleanSection(string $phptFile): self
    {
        return self::forPhptFile($phptFile, 'clean.php');
    }

    /**
     * @param non-empty-string $path
     */
    private function __construct(string $path)
    {
        $this->path = $path;
    }

    /**
     * @return non-empty-string
     */
    public function path(): string
    {
        return $this->path;
    }

    /**
     * The directory the child process runs from, so that a file that is
     * required with a path relative to the directory of the PHPT file is
     * found.
     *
     * @return non-empty-string
     */
    public function workingDirectory(): string
    {
        return dirname($this->path);
    }

    /**
     * Whether the file this code is written to already exists.
     *
     * A directory may hold both "example.phpt" and "example.php", and the
     * latter belongs to the project the test belongs to. Such a file is not
     * overwritten.
     */
    public function exists(): bool
    {
        return file_exists($this->path);
    }

    /**
     * Writes the code of the PHPT file to this file.
     *
     * @param non-empty-string $code
     *
     * @throws FileCannotBeWrittenException
     */
    public function write(string $code): void
    {
        if (file_put_contents($this->path, $code) === false) {
            throw new FileCannotBeWrittenException($this->path);
        }
    }

    /**
     * Removes this file.
     */
    public function remove(): void
    {
        if (!file_exists($this->path)) {
            return;
        }

        @unlink($this->path);
    }

    /**
     * @param non-empty-string $phptFile
     * @param non-empty-string $suffix
     */
    private static function forPhptFile(string $phptFile, string $suffix): self
    {
        return new self(
            dirname($phptFile) . DIRECTORY_SEPARATOR . basename($phptFile, 'phpt') . $suffix,
        );
    }
}
