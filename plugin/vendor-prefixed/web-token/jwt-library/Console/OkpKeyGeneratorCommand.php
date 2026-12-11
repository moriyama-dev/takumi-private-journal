<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Console;

use InvalidArgumentException;
use TKJournal\Vendor\Jose\Component\KeyManagement\JWKFactory;
use TKJournal\Vendor\Symfony\Component\Console\Attribute\AsCommand;
use TKJournal\Vendor\Symfony\Component\Console\Input\InputArgument;
use TKJournal\Vendor\Symfony\Component\Console\Input\InputInterface;
use TKJournal\Vendor\Symfony\Component\Console\Output\OutputInterface;
use function is_string;

#[AsCommand(name: 'key:generate:okp', description: 'Generate an Octet Key Pair key (JWK format)',)]
final class OkpKeyGeneratorCommand extends GeneratorCommand
{
    protected static $defaultName = 'key:generate:okp';

    protected static $defaultDescription = 'Generate an Octet Key Pair key (JWK format)';

    protected function configure(): void
    {
        parent::configure();
        $this->addArgument('curve', InputArgument::REQUIRED, 'Curve of the key.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $curve = $input->getArgument('curve');
        if (! is_string($curve)) {
            throw new InvalidArgumentException('Invalid curve');
        }
        $args = $this->getOptions($input);

        $jwk = JWKFactory::createOKPKey($curve, $args);
        $this->prepareJsonOutput($input, $output, $jwk);

        return self::SUCCESS;
    }
}
