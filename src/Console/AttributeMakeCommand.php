<?php

namespace Reptily\LaravelAttributes\Console;

use Illuminate\Console\GeneratorCommand;

class AttributeMakeCommand extends GeneratorCommand
{
    protected $name = 'make:attribute';
    protected $description = 'Create a new attribute and its action class';
    protected $type = 'Attribute';

    protected function getStub()
    {
        return __DIR__ . '/../../stubs/attribute.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '\Attributes';
    }

    public function handle()
    {
        if (parent::handle() === false && !$this->option('force')) {
            return false;
        }

        $this->createAction();
    }

    protected function createAction()
    {
        $name = $this->getNameInput();
        $this->call('make:attribute-action', [
            'name' => "{$name}Action",
        ]);
    }
}
