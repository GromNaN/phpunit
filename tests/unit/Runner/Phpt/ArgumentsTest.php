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

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\TestCase;

#[CoversClass(Arguments::class)]
#[Small]
#[Group('test-runner')]
#[Group('test-runner/phpt')]
final class ArgumentsTest extends TestCase
{
    /**
     * @return non-empty-array<string, array{string, list<string>}>
     */
    public static function provider(): array
    {
        return [
            'empty text' => [
                '',
                [],
            ],

            'text with spaces' => [
                'a b c',
                ['a', 'b', 'c'],
            ],

            'text with repeated spaces' => [
                'a  b',
                ['a', 'b'],
            ],

            'argument enclosed in double quotes' => [
                '"a b" c',
                ['a b', 'c'],
            ],

            'argument enclosed in single quotes' => [
                "'a b' c",
                ['a b', 'c'],
            ],

            'escaped space' => [
                'a\\ b',
                ['a b'],
            ],

            'empty argument enclosed in double quotes' => [
                '""',
                [],
            ],
        ];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('provider')]
    public function testSplitsTextTheWayAShellDoes(string $text, array $expected): void
    {
        $this->assertSame($expected, Arguments::fromString($text)->toArray());
    }
}
