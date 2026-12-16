<?php

namespace Jevets\Kirby\Flash\Tests;

use Jevets\Kirby\Flash;

abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    /**
     * Default preparation for each test.
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->nextPageLoad();
        // run two full page loads to ensure each test is isolated
        $this->nextPageLoad();
    }

    /**
     * Clears the stored static Flash instance, simulating a new page load
     */
    public function nextPageLoad()
    {
        $destroyInstance = function () {
            static::$instance = null;
        };
        $destroyInstance = $destroyInstance->bindTo(null, Flash::class);
        $destroyInstance();
    }
}
