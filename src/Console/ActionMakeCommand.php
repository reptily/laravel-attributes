<?php

namespace Reptily\LaravelAttributes\Console;


use Illuminate\Console\GeneratorCommand;

class ActionMakeCommand extends GeneratorCommand
{
    protected $name = 'make:attribute-action';
    protected $type = 'Action';

    protected function getStub()
    {
        return __DIR__ . '/../../stubs/action.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '\Actions';
    }
}
