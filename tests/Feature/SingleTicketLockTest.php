<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SingleTicketLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_busy_tech_is_blocked_from_claiming_second_ticket_and_sees_focus_mode_ui(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $busyTech = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $availableTech = User::where('email', 'tech2@nexusdesk.com')->firstOrFail();
        $openTicket = Ticket::where('status', 'Open')->whereNull('tech_id')->firstOrFail();

        // Busy tech sees Focus Mode card, requester mailto, and locked queue buttons
        $this->actingAs($busyTech)
            ->get(route('tech.workspace'))
            ->assertOk()
            ->assertSee('1 / 1 — Busy')
            ->assertSee('TCK-0013')
            ->assertSee('AB-CSCO-9300-01')
            ->assertSee('Ahmad Mansour')
            ->assertSee('mailto:client@arabbank.com', false)
            ->assertSee('Locked — Finish Active Task');

        // Free tech2 via Admin Unassign so we can verify the Available empty dispatch UI
        $tech2Active = Ticket::where('tech_id', $availableTech->id)->where('status', 'In Progress')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.tickets.unassign', $tech2Active))->assertRedirect(route('admin.dashboard'));

        // Available tech sees empty dispatch state and active Assign to Me buttons
        $this->actingAs($availableTech)
            ->get(route('tech.workspace'))
            ->assertOk()
            ->assertSee('0 / 1 — Available')
            ->assertSee('Available for Dispatch — Select a ticket from the Global Open Queue')
            ->assertSee('Assign to Me');

        // Busy tech attempts to claim a second ticket -> blocked with exact error flash
        $expectedError = 'You already have an active ticket. Resolve or release it before claiming another.';

        $response = $this->actingAs($busyTech)
            ->from(route('tech.workspace'))
            ->post(route('tech.tickets.claim', $openTicket));

        $response->assertRedirect(route('tech.workspace'));
        $response->assertSessionHas('error', $expectedError);
        $response->assertSessionHasErrors(['error' => $expectedError]);

        $openTicket->refresh();
        $this->assertEquals('Open', $openTicket->status);
        $this->assertNull($openTicket->tech_id);
        $this->assertEquals(1, Ticket::where('tech_id', $busyTech->id)->where('status', 'In Progress')->count());
    }

    public function test_releasing_escalating_or_resolving_active_ticket_unlocks_tech_or_auto_pulls_next_ticket(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tech = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $initialActive = Ticket::where('tech_id', $tech->id)->where('status', 'In Progress')->firstOrFail();
        $openTickets = Ticket::where('status', 'Open')->whereNull('tech_id')->orderBy('id')->take(3)->get();

        // 1. RELEASE unlocks tech (since tech2 & tech3 are busy, ticket stays Open) -> tech can claim Open Ticket #1
        $this->actingAs($tech)
            ->post(route('tech.tickets.release', $initialActive))
            ->assertRedirect();

        $this->assertEquals(0, Ticket::where('tech_id', $tech->id)->where('status', 'In Progress')->count());

        $ticketA = $openTickets[0];
        $this->actingAs($tech)
            ->post(route('tech.tickets.claim', $ticketA))
            ->assertRedirect()
            ->assertSessionHas('success');

        $ticketA->refresh();
        $this->assertEquals('In Progress', $ticketA->status);
        $this->assertEquals($tech->id, $ticketA->tech_id);

        // 2. ESCALATE unlocks tech -> can claim Open Ticket #2
        $this->actingAs($tech)
            ->post(route('tech.tickets.escalate', $ticketA), [
                'escalation_reason' => 'Core routing table anomaly requires Tier 2 architecture escalation.',
            ])
            ->assertRedirect(route('tech.workspace'));

        $ticketA->refresh();
        $this->assertEquals('Escalated', $ticketA->status);
        $this->assertEquals(0, Ticket::where('tech_id', $tech->id)->where('status', 'In Progress')->count());

        $ticketB = $openTickets[1];
        $this->actingAs($tech)
            ->post(route('tech.tickets.claim', $ticketB))
            ->assertRedirect()
            ->assertSessionHas('success');

        $ticketB->refresh();
        $this->assertEquals('In Progress', $ticketB->status);
        $this->assertEquals($tech->id, $ticketB->tech_id);

        // 3. RESOLVE marks ticketB Resolved and Trigger B auto-pulls the highest priority Open ticket (keeping 1 / 1 single-ticket lock!)
        $this->actingAs($tech)
            ->post(route('tech.tickets.resolve', $ticketB), [
                'root_cause'    => 'Stale ARP cache entry on distribution VLAN',
                'actions_taken' => ['Reconfigured Network / VLAN', 'Ran Diagnostic Health Check'],
                'worklog_notes' => 'Flushed ARP table on distribution gateway and verified end-to-end reachability.',
            ])
            ->assertRedirect(route('tech.workspace'));

        $ticketB->refresh();
        $this->assertEquals('Resolved', $ticketB->status);
        $this->assertEquals(1, Ticket::where('tech_id', $tech->id)->where('status', 'In Progress')->count());
    }

    public function test_admin_force_assign_enforces_single_ticket_lock_and_syncs_availability_ui(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $busyTech = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $availableTech = User::where('email', 'tech2@nexusdesk.com')->firstOrFail();

        $openTicket = Ticket::where('status', 'Open')->whereNull('tech_id')->firstOrFail();
        $resolvedTicket = Ticket::where('status', 'Resolved')->firstOrFail();

        // Golden Seeder starts all 3 technicians Busy (0 / 3 Available)
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('0 / 3 Available')
            ->assertSee('Zaid Al-Masri (Busy — TCK-0013)')
            ->assertSee('Mohammad Khoury (Busy — TCK-0015)')
            ->assertSee('Tariq Al-Omari (Busy — TCK-0016)');

        // Unassign tech2 so 1 / 3 becomes Available for Force Assign verification
        $tech2Active = Ticket::where('tech_id', $availableTech->id)->where('status', 'In Progress')->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.tickets.unassign', $tech2Active))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 / 3 Available')
            ->assertSee('Mohammad Khoury (Available)')
            ->assertSee('Zaid Al-Masri (Busy — TCK-0013)');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Busy — TCK-0013')
            ->assertSee('Available');

        // 1. Force Assign to BUSY tech -> rejected with validation error
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.tickets.assign', $openTicket), [
                'tech_id' => $busyTech->id,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('tech_id');

        $openTicket->refresh();
        $this->assertEquals('Open', $openTicket->status);
        $this->assertNull($openTicket->tech_id);

        // 2. Force Assign a RESOLVED ticket -> rejected
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.tickets.assign', $resolvedTicket), [
                'tech_id' => $availableTech->id,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('ticket');

        $resolvedTicket->refresh();
        $this->assertEquals('Resolved', $resolvedTicket->status);

        // 3. Force Assign to AVAILABLE tech -> succeeds and updates KPI back to 0 / 3 Available
        $this->actingAs($admin)
            ->post(route('admin.tickets.assign', $openTicket), [
                'tech_id' => $availableTech->id,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $openTicket->refresh();
        $this->assertEquals('In Progress', $openTicket->status);
        $this->assertEquals($availableTech->id, $openTicket->tech_id);
        $this->assertNotNull($openTicket->assigned_at);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('0 / 3 Available');
    }
}
