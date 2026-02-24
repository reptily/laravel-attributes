<?php

namespace Reptily\LaravelAttributes;

interface ActionInterface
{
    public function after(array $params);
    public function before(array $params);
}