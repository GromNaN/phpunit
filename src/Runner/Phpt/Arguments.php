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

use function strlen;

/**
 * The arguments of the --ARGS-- section of a PHPT test.
 *
 * run-tests.php of php-src appends the section to the command line of the
 * child process, so that the shell splits it: an argument that is enclosed
 * in single or double quotes, or that contains an escaped space, is one
 * argument.
 *
 * @no-named-arguments Parameter names are not covered by the backward compatibility promise for PHPUnit
 *
 * @internal This class is not covered by the backward compatibility promise for PHPUnit
 */
final readonly class Arguments
{
    /**
     * @var list<non-empty-string>
     */
    private array $arguments;

    /**
     * Splits the given text the way a shell splits a command line.
     */
    public static function fromString(string $text): self
    {
        $arguments = [];
        $current   = '';
        $started   = false;
        $quote     = null;
        $escaped   = false;

        $length = strlen($text);

        for ($i = 0; $i < $length; $i++) {
            $character = $text[$i];

            if ($escaped) {
                $current .= $character;
                $escaped = false;

                continue;
            }

            if ($character === '\\' && $quote !== "'") {
                $escaped = true;

                continue;
            }

            if ($quote !== null) {
                if ($character === $quote) {
                    $quote = null;

                    continue;
                }

                $current .= $character;

                continue;
            }

            if ($character === '"' || $character === "'") {
                $quote   = $character;
                $started = true;

                continue;
            }

            if ($character === ' ' || $character === "\t" || $character === "\n" || $character === "\r") {
                if ($started) {
                    if ($current !== '') {
                        $arguments[] = $current;
                    }

                    $current = '';
                    $started = false;
                }

                continue;
            }

            $current .= $character;
            $started = true;
        }

        if ($started && $current !== '') {
            $arguments[] = $current;
        }

        return new self($arguments);
    }

    /**
     * @param list<non-empty-string> $arguments
     */
    private function __construct(array $arguments)
    {
        $this->arguments = $arguments;
    }

    /**
     * @return list<non-empty-string>
     */
    public function toArray(): array
    {
        return $this->arguments;
    }
}
