<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\KeyManagement\Analyzer;

use TKJournal\Vendor\Jose\Component\Core\Util\Ecc\Curve;
use TKJournal\Vendor\Jose\Component\Core\Util\Ecc\NistCurve;
use Override;

final readonly class ES384KeyAnalyzer extends ESKeyAnalyzer
{
    #[Override]
    protected function getAlgorithmName(): string
    {
        return 'ES384';
    }

    #[Override]
    protected function getCurveName(): string
    {
        return 'P-384';
    }

    #[Override]
    protected function getCurve(): Curve
    {
        return NistCurve::curve384();
    }

    #[Override]
    protected function getKeySize(): int
    {
        return 384;
    }
}
