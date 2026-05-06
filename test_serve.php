<?php

$app = require 'bootstrap/app.php';

use Symfony\Component\Process\Process;

$server = file_exists(base_path('server.php'))
    ? base_path('server.php')
    : __DIR__ . '/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';

echo "Server file: " . $server . PHP_EOL;
echo "File exists: " . (file_exists($server) ? 'yes' : 'no') . PHP_EOL;
echo "Public path: " . public_path() . PHP_EOL;
echo "Base path: " . base_path() . PHP_EOL;

$command = [
    PHP_BINARY,
    '-S',
    '127.0.0.1:8000',
    $server,
];

echo "Command: " . implode(' ', $command) . PHP_EOL;

$process = new Process($command, public_path());
$process->setTimeout(null);

echo "Starting process..." . PHP_EOL;
$process->start(function ($type, $buffer) {
    echo $buffer;
});

while ($process->isRunning()) {
    usleep(100000);
}

echo "Process exited with code: " . $process->getExitCode() . PHP_EOL;
echo "Error output: " . $process->getErrorOutput() . PHP_EOL;
