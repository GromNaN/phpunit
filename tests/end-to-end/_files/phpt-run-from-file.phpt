--TEST--
PHPT test executed from a file sees the path of that file
--FILE--
<?php declare(strict_types=1);
printf("FILE=%s\n", basename(__FILE__));
printf("DIR=%s\n", basename(__DIR__));
--EXPECT--
FILE=phpt-run-from-file.php
DIR=_files
