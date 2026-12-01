<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketPurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_tickets()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(); // Need TicketFactory

        $response = $this->actingAs($user)->get('/tickets');

        $response->assertStatus(200);
        $response->assertSee($ticket->title);
    }

    public function test_user_can_purchase_ticket()
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        
        $ticket = Ticket::create([
            'user_id' => $seller->id,
            'title' => 'Test Event',
            'description' => 'Test Desc',
            'price' => 100.00,
            'location' => 'Test Loc',
            'event_date' => now()->addDay(),
            'status' => 'available',
        ]);

        $response = $this->actingAs($buyer)->post("/tickets/{$ticket->id}/purchase");

        $response->assertRedirect('/tickets');
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('orders', [
            'buyer_id' => $buyer->id,
            'ticket_id' => $ticket->id,
            'total_amount' => 100.00,
            'commission_amount' => 3.00,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'sold',
        ]);
    }
}
