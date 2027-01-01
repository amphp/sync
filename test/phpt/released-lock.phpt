--TEST--
The test fiber does not retain the first released lock
--FILE--
<?php

require __DIR__ . '/../../vendor/autoload.php';

$lock = new \Amp\Sync\Lock(static function () {
    echo "released\n";
});
$reference = \WeakReference::create($lock);

$lock->release();
unset($lock);

var_dump($reference->get() === null);

?>
--EXPECT--
released
bool(true)
