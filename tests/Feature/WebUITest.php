<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WebUITest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Cache::forget('blockchain');
        parent::tearDown();
    }

    public function test_dashboard_loads_correctly(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Blockchain Demo');
    }

    public function test_add_transaction_form_submission(): void
    {
        $response = $this->post(route('blockchain.transaction'), [
            'sender' => 'Alice',
            'recipient' => 'Bob',
            'amount' => 50,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success', 'Transaction added successfully.');

        $blockchain = Cache::get('blockchain');
        $this->assertEquals(1, $blockchain->getPendingTransactions()->count());
    }

    public function test_mine_block_button(): void
    {
        $this->post(route('blockchain.transaction'), ['sender' => 'A', 'recipient' => 'B', 'amount' => 1]);

        $response = $this->post(route('blockchain.mine'));
        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        $blockchain = Cache::get('blockchain');
        $this->assertEquals(2, $blockchain->getChain()->count());
        $this->assertEquals(0, $blockchain->getPendingTransactions()->count());
    }
}
