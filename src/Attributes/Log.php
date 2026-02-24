<?php

namespace Reptily\LaravelAttributes\Attributes;

use Attribute;
use Illuminate\Http\Request;
use Reptily\LaravelAttributes\Actions\LogAction;
use Reptily\LaravelAttributes\AttributesInterface;


#[Attribute(\Attribute::TARGET_METHOD)]
final class Log implements AttributesInterface
{
    public function __construct(
        private Request $request
    ) {}

    public function actionClass(): string
    {
        return LogAction::class;
    }
}