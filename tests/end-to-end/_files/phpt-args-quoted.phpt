--TEST--
PHPT runner splits the ARGS section the way a shell does
--ARGS--
"a b" c
--FILE--
<?php declare(strict_types=1);
echo json_encode(array_slice($argv, 1)), "\n";
--EXPECT--
["a b","c"]
