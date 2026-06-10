<?php

namespace App\Tests;

use App\Tests\Traits\ManagePrivateProperties;
use PHPUnit\Framework\TestCase;

abstract class TestCaseBase extends TestCase
{
    use ManagePrivateProperties;
}
