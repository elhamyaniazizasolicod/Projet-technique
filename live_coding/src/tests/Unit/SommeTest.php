<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Service\SommeService;
class SommeTest extends TestCase
{
    
    public function test_add_is_working(): void
    {
        $service = new SommeService();
        $this->assertEquals(5,$service->somme(3,2));
    }
}