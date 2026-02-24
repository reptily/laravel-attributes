<?php

namespace Reptily\LaravelAttributes\Attributes;


use Reptily\LaravelAttributes\Actions\LongPollingAction;
use Reptily\LaravelAttributes\AttributesInterface;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
final class LongPolling implements AttributesInterface
{
    public function __construct(
        public int $maxwait = 3600,
    ) {
    }

    public function actionClass(): string
    {
        return LongPollingAction::class;
    }
}