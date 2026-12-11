<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Console;

use TKJournal\Vendor\Jose\Component\KeyManagement\JWKFactory;
use TKJournal\Vendor\Symfony\Component\Console\Attribute\AsCommand;
use TKJournal\Vendor\Symfony\Component\Console\Input\InputInterface;
use TKJournal\Vendor\Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'key:generate:none',
    description: 'Generate a none key (JWK format). This key type is only supposed to be used with the "none" algorithm.',
)]
final class NoneKeyGeneratorCommand extends GeneratorCommand
{
    protected static $defaultName = 'key:generate:none';

    protected static $defaultDescription = 'Generate a none key (JWK format). This key type is only supposed to be used with the "none" algorithm.';

    protected function configure(): void
    {
        parent::configure();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $args = $this->getOptions($input);

        $jwk = JWKFactory::createNoneKey($args);
        $this->prepareJsonOutput($input, $output, $jwk);

        return self::SUCCESS;
    }
}
