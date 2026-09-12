<?php

namespace Tests\Feature;

use App\Support\Cpf;
use Tests\TestCase;

class PagBankCheckoutTest extends TestCase
{
    public function test_cpf_validator(): void
    {
        $this->assertTrue(Cpf::isValid('11144477735'));
        $this->assertFalse(Cpf::isValid('11111111111'));
        $this->assertFalse(Cpf::isValid('123'));
    }
}
