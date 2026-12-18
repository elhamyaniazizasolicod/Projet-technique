<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SommeTest extends TestCase
{
    public function test_somme_de_deux_nombres(): void
    {
        $x = 3;
        $y = 5;

        $resultat = $x + $y;

        $this->assertEquals(8, $resultat);
    }
}