--TEST--
PHPT test executed from a file can require a file next to it
--FILE--
<?php declare(strict_types=1);
require __DIR__ . '/phpt-run-from-file-helper.inc';
--EXPECT--
helper
