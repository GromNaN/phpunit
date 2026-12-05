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
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\TestCase;

#[CoversClass(Arguments::class)]
#[Small]
#[Group('test-runner')]
#[Group('test-runner/phpt')]
final class ArgumentsTest extends TestCase
{
    public function testSplitsTextOnSpaces(): void
    {
        $this->assertSame(['a', 'b', 'c'], Arguments::fromString('a b c')->toArray());
    }

    public function testReturnsNoArgumentsForEmptyText(): void
    {
        $this->assertSame([], Arguments::fromString('')->toArray());
    }

    public function testIgnoresRepeatedSpaces(): void
    {
        $this->assertSame(['a', 'b'], Arguments::fromString('a  b')->toArray());
    }

    public function testKeepsAnArgumentThatIsEnclosedInDoubleQuotes(): void
    {
        $this->assertSame(['a b', 'c'], Arguments::fromString('"a b" c')->toArray());
    }

    public function testKeepsAnArgumentThatIsEnclosedInSingleQuotes(): void
    {
        $this->assertSame(['a b', 'c'], Arguments::fromString("'a b' c")->toArray());
    }

    public function testKeepsAnEscapedSpace(): void
    {
        $this->assertSame(['a b'], Arguments::fromString('a\\ b')->toArray());
    }

    public function testDropsAnArgumentThatIsEmpty(): void
    {
        $this->assertSame([], Arguments::fromString('""')->toArray());
    }
}
