<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Console;

use TKJournal\Vendor\Jose\Component\Core\Util\JsonConverter;
use JsonSerializable;
use TKJournal\Vendor\Symfony\Component\Console\Command\Command;
use TKJournal\Vendor\Symfony\Component\Console\Input\InputInterface;
use TKJournal\Vendor\Symfony\Component\Console\Output\OutputInterface;

abstract class ObjectOutputCommand extends Command
{
    protected function prepareJsonOutput(InputInterface $input, OutputInterface $output, JsonSerializable $json): void
    {
        $data = JsonConverter::encode($json);
        $output->write($data);
    }
}
