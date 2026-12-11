<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Console;

use InvalidArgumentException;
use TKJournal\Vendor\Jose\Component\KeyManagement\JWKFactory;
use TKJournal\Vendor\Symfony\Component\Console\Attribute\AsCommand;
use TKJournal\Vendor\Symfony\Component\Console\Input\InputArgument;
use TKJournal\Vendor\Symfony\Component\Console\Input\InputInterface;
use TKJournal\Vendor\Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'key:generate:rsa', description: 'Generate a RSA key (JWK format)',)]
final class RsaKeyGeneratorCommand extends GeneratorCommand
{
    protected static $defaultName = 'key:generate:rsa';

    protected static $defaultDescription = 'Generate a RSA key (JWK format)';

    protected function configure(): void
    {
        parent::configure();
        $this->addArgument('size', InputArgument::REQUIRED, 'Key size.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $size = (int) $input->getArgument('size');
        $args = $this->getOptions($input);
        if ($size < 1) {
            throw new InvalidArgumentException('Invalid size');
        }

        $jwk = JWKFactory::createRSAKey($size, $args);
        $this->prepareJsonOutput($input, $output, $jwk);

        return self::SUCCESS;
    }
}
