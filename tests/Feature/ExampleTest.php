<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_tamu_harus_masuk_sebelum_melihat_permintaan(): void
    {
        $this->get('/')->assertRedirect('/permintaan');
        $this->get('/permintaan')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }
}
