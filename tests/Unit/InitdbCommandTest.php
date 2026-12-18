<?php

use Fuel\Lpg\Commands\LpgCommand;

it('initialises the cluster as UTF8 with the C locale', function (): void {
    expect(LpgCommand::initdbCommand('/bin/initdb', '/data', 'postgres'))->toBe([
        '/bin/initdb',
        '-D', '/data',
        '--username=postgres',
        '--auth=trust',
        '--encoding=UTF8',
        '--locale=C',
        '--no-instructions',
    ]);
});
