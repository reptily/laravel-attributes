<?php

namespace Reptily\LaravelAttributes\Attributes;


use Reptily\LaravelAttributes\Actions\CacheAction;
use Reptily\LaravelAttributes\AttributesInterface;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::TARGET_FUNCTION)]
final class Cache implements AttributesInterface
{
    public array $variables;

    public function __construct(
        public ?string $expires = null,
        public int|string|null $maxage = null,
    ) {}

    public function actionClass(): string
    {
        return CacheAction::class;
    }
}