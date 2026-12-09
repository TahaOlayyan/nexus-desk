<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PriorityScoringService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AutomationAndControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_weighted_priority_calculation_accuracy_and_server_side_rejection_of_tampered_priority(): void
    {
        $service = new PriorityScoringService();

        // Max: Impact 3 (9) + Urgency 3 (9) + Security/Network 3 (6) + Gold 3 (3) = 27 -> P1
        $max = $service->calculate(3, 3, 'Security', 'Gold');
        $this->assertSame(27, $max['priority_score']);
        $this->assertSame('P1', $max['priority']);

        // Boundary P1 (21): Impact 2 (6) + Urgency 2 (6) + Network 3 (6) + Gold 3 (3) = 21 -> P1
        $p1Boundary = $service->calculate(2, 2, 'Network', 'Gold');
        $this->assertSame(21, $p1Boundary['priority_score']);
        $this->assertSame('P1', $p1Boundary['priority']);

        // Boundary P2 top (20): Impact 2 (6) + Urgency 2 (6) + Security 3 (6) + Silver 2 (2) = 20 -> P2
        $p2Top = $service->calculate(2, 2, 'Security', 'Silver');
        $this->assertSame(20, $p2Top['priority_score']);
        $this->assertSame('P2', $p2Top['priority']);

        // Boundary P2 bottom (15): Impact 2 (6) + Urgency 1 (3) + Hardware 2 (4) + Silver 2 (2) = 15 -> P2
        $p2Bottom = $service->calculate(2, 1, 'Hardware', 'Silver');
        $this->assertSame(15, $p2Bottom['priority_score']);
        $this->assertSame('P2', $p2Bottom['priority']);

        // Boundary P3 top (14): Impact 2 (6) + Urgency 1 (3) + Hardware 2 (4) + Bronze 1 (1) = 14 -> P3
        $p3Top = $service->calculate(2, 1, 'Hardware', 'Bronze');
        $this->assertSame(14, $p3Top['priority_score']);
        $this->assertSame('P3', $p3Top['priority']);

        // Min P3 (9): Impact 1 (3) + Urgency 1 (3) + Software 1 (2) + Bronze 1 (1) = 9 -> P3
        $min = $service->calculate(1, 1, 'Software', 'Bronze');
        $this->assertSame(9, $min['priority_score']);
        $this->assertSame('P3', $min['priority']);

        // Server-side rejection of client-tampered priority & priority_score
        $this->seed(DatabaseSeeder::class);

        $novaClient = User::where('email', 'client@nova.jo')->firstOrFail();
        $softwareAsset = Asset::where('company_id', $novaClient->company_id)
            ->where('category', 'Software')
            ->firstOrFail();

        $this->actingAs($novaClient)->post(route('client.tickets.store'), [
            'category'       => 'Software',
            'asset_id'       => $softwareAsset->id,
            'impact'         => 1,
            'urgency'        => 1,
            'priority'       => 'P1', // Tampered payload!
            'priority_score' => 27,   // Tampered payload!
            'description'    => 'Minor UI cosmetic misalignment on single agent desktop.',
        ])->assertRedirect(route('client.dashboard'));

        $created = Ticket::latest('id')->firstOrFail();
        $this->assertSame('P3', $created->priority);
        $this->assertSame(9, $created->priority_score);
        $this->assertSame(1, $created->impact);
        $this->assertSame(1, $created->urgency);
    }

    public function test_anti_starvation_sla_aging_boosts_older_lower_priority_ticket_above_fresh_higher_priority_ticket(): void
    {
        $goldCompany = Company::create([
            'name'                 => 'Apex Financial',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => 120,
        ]);

        $client = User::create([
            'company_id' => $goldCompany->id,
            'name'       => 'Apex Client',
            'email'      => 'client@apex.test',
            'password'   => Hash::make('password123'),
            'role'       => 'client',
        ]);

        $tech = User::create([
            'company_id' => null,
            'name'       => 'Queue Tech',
            'email'      => 'tech@apex.test',
            'password'   => Hash::make('password123'),
            'role'       => 'tech',
        ]);

        $asset = Asset::create([
            'company_id'    => $goldCompany->id,
            'name'          => 'Core Storage Array',
            'serial_number' => 'APX-HW-01',
            'category'      => 'Hardware',
            'status'        => 'Operational',
        ]);

        // Older P2 ticket: base 19 + floor((108 / 120) * 10) [+9] = effective 28
        $agedP2 = new Ticket([
            'company_id'     => $goldCompany->id,
            'asset_id'       => $asset->id,
            'client_id'      => $client->id,
            'tech_id'        => null,
            'category'       => 'Hardware',
            'priority'       => 'P2',
            'impact'         => 2,
            'urgency'        => 2,
            'priority_score' => 19,
            'status'         => 'Open',
            'description'    => 'Aged P2 storage latency warning waiting nearly one full SLA cycle.',
            'sla_breached'   => false,
        ]);
        $agedP2->created_at = now()->subMinutes(108);
        $agedP2->updated_at = now()->subMinutes(108);
        $agedP2->save();

        // Fresh P1 ticket: base 24 + 0 = effective 24
        $freshP1 = new Ticket([
            'company_id'     => $goldCompany->id,
            'asset_id'       => $asset->id,
            'client_id'      => $client->id,
            'tech_id'        => null,
            'category'       => 'Network',
            'priority'       => 'P1',
            'impact'         => 3,
            'urgency'        => 3,
            'priority_score' => 24,
            'status'         => 'Open',
            'description'    => 'Fresh P1 network alert opened moments ago.',
            'sla_breached'   => false,
        ]);
        $freshP1->created_at = now()->subMinutes(5);
        $freshP1->updated_at = now()->subMinutes(5);
        $freshP1->save();

        $agedP2->load('company');
        $freshP1->load('company');

        $this->assertSame(9, $agedP2->aging_bonus);
        $this->assertSame(28, $agedP2->effective_score);
        $this->assertSame(0, $freshP1->aging_bonus);
        $this->assertSame(24, $freshP1->effective_score);

        // Verify Technician Global Open Queue renders aged P2 BEFORE fresh P1
        $agedCode = 'TCK-' . str_pad((string) $agedP2->id, 4, '0', STR_PAD_LEFT);
        $freshCode = 'TCK-' . str_pad((string) $freshP1->id, 4, '0', STR_PAD_LEFT);

        $this->actingAs($tech)
            ->get(route('tech.workspace'))
            ->assertOk()
            ->assertSeeInOrder([$agedCode, $freshCode]);
    }

    public function test_auto_dispatch_trigger_a_assigns_least_loaded_tech_and_leaves_open_when_all_busy(): void
    {
        $company = Company::create([
            'name'                 => 'Dispatch Corp',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => 120,
        ]);

        $admin = User::create([
            'name'     => 'Dispatch Admin',
            'email'    => 'admin@dispatch.test',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $client = User::create([
            'company_id' => $company->id,
            'name'       => 'Dispatch Client',
            'email'      => 'client@dispatch.test',
            'password'   => Hash::make('password123'),
            'role'       => 'client',
        ]);

        $techA = User::create([
            'name'     => 'Tech Alpha',
            'email'    => 'techa@dispatch.test',
            'password' => Hash::make('password123'),
            'role'     => 'tech',
        ]);

        $techB = User::create([
            'name'     => 'Tech Beta',
            'email'    => 'techb@dispatch.test',
            'password' => Hash::make('password123'),
            'role'     => 'tech',
        ]);

        $asset = Asset::create([
            'company_id'    => $company->id,
            'name'          => 'Core Firewall',
            'serial_number' => 'DSP-FW-01',
            'category'      => 'Security',
            'status'        => 'Operational',
        ]);

        // Give Tech Alpha 1 resolved ticket today; Tech Beta has 0 resolved today -> Tech Beta must win first!
        Ticket::create([
            'company_id'     => $company->id,
            'asset_id'       => $asset->id,
            'client_id'      => $client->id,
            'tech_id'        => $techA->id,
            'category'       => 'Network',
            'priority'       => 'P2',
            'impact'         => 2,
            'urgency'        => 2,
            'priority_score' => 21,
            'status'         => 'Resolved',
            'description'    => 'Earlier resolved incident today.',
            'worklog_notes'  => 'Resolved earlier today.',
            'assigned_at'    => now()->subMinutes(15),
            'resolved_at'    => now(),
        ]);

        // 1. Client creates Ticket #1 -> auto-dispatched to Tech Beta (0 resolved today)
        $this->actingAs($client)->post(route('client.tickets.store'), [
            'category'    => 'Network',
            'asset_id'    => $asset->id,
            'impact'      => 3,
            'urgency'     => 3,
            'description' => 'Critical firewall cluster packet drop.',
        ])->assertRedirect(route('client.dashboard'));

        $ticket1 = Ticket::latest('id')->firstOrFail();
        $this->assertSame('In Progress', $ticket1->status);
        $this->assertSame($techB->id, $ticket1->tech_id);
        $this->assertNotNull($ticket1->assigned_at);
        $this->assertSame(1, $techB->unreadNotifications()->count());
        $this->assertSame(1, $client->unreadNotifications()->count());
        $this->assertSame(0, $admin->unreadNotifications()->count());

        // 2. Client creates Ticket #2 -> Tech Beta is now busy, so Tech Alpha receives it
        $this->actingAs($client)->post(route('client.tickets.store'), [
            'category'    => 'Network',
            'asset_id'    => $asset->id,
            'impact'      => 2,
            'urgency'     => 2,
            'description' => 'Secondary VPN tunnel latency.',
        ])->assertRedirect(route('client.dashboard'));

        $ticket2 = Ticket::latest('id')->firstOrFail();
        $this->assertSame('In Progress', $ticket2->status);
        $this->assertSame($techA->id, $ticket2->tech_id);

        // 3. Client creates Ticket #3 -> ALL techs are now busy -> stays Open (tech_id = null) & notifies Admin
        $this->actingAs($client)->post(route('client.tickets.store'), [
            'category'    => 'Hardware',
            'asset_id'    => $asset->id,
            'impact'      => 1,
            'urgency'     => 2,
            'description' => 'Queued ticket when all technicians are locked.',
        ])->assertRedirect(route('client.dashboard'));

        $ticket3 = Ticket::latest('id')->firstOrFail();
        $this->assertSame('Open', $ticket3->status);
        $this->assertNull($ticket3->tech_id);
        $this->assertSame(1, $admin->unreadNotifications()->count());
    }

    public function test_auto_dispatch_trigger_b_pulls_highest_effective_score_open_ticket_and_ignores_escalated(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tech1 = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $activeTicket = Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->firstOrFail();

        // In Golden Seeder:
        // - TCK-0008 is Escalated P1 (27/27) -> MUST be ignored by Auto-Dispatch!
        // - TCK-0010 is Open P2 (19/27) aged 108m on 120m Gold SLA (+9 aging => Effective Score 28)
        // - TCK-0014 is Open P1 (24/27) aged 10m on 120m Gold SLA (+0 aging => Effective Score 24)
        $escalatedTicket = Ticket::findOrFail(8);
        $agedOpenTicket = Ticket::findOrFail(10);

        $response = $this->actingAs($tech1)->post(route('tech.tickets.resolve', $activeTicket), [
            'root_cause'    => 'Faulty fiber patch cord on core uplink',
            'actions_taken' => ['Replaced Faulty Cable / Component', 'Ran Diagnostic Health Check'],
            'worklog_notes' => 'Replaced LC-LC single-mode patch cord and confirmed zero CRC errors.',
        ]);

        $response->assertRedirect(route('tech.workspace'));
        $response->assertSessionHas('success', 'Ticket TCK-0013 resolved! Auto-Dispatch assigned your next priority task: TCK-0010.');

        $activeTicket->refresh();
        $agedOpenTicket->refresh();
        $escalatedTicket->refresh();

        $this->assertSame('Resolved', $activeTicket->status);
        $this->assertSame('In Progress', $agedOpenTicket->status);
        $this->assertSame($tech1->id, $agedOpenTicket->tech_id);
        $this->assertSame('Escalated', $escalatedTicket->status);

        // Clear remaining Open tickets and verify resolving enters clean Available state without touching Escalated
        Ticket::where('status', 'Open')->delete();

        $this->actingAs($tech1)->post(route('tech.tickets.resolve', $agedOpenTicket), [
            'root_cause'    => 'Replaced worn NVMe flash cache module',
            'actions_taken' => ['Replaced Faulty Cable / Component'],
            'worklog_notes' => 'Hot-swapped slot 6 flash module and verified cell rebuild completion.',
        ])->assertRedirect(route('tech.workspace'));

        $this->assertSame(0, Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->count());
        $this->assertSame('Escalated', $escalatedTicket->fresh()->status);
    }

    public function test_tech_release_hands_off_to_another_available_tech_and_never_reassigns_releasing_tech(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $tech1 = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $tech3 = User::where('email', 'tech3@nexusdesk.com')->firstOrFail();

        $tech1Ticket = Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->firstOrFail();
        $tech3Ticket = Ticket::where('tech_id', $tech3->id)->where('status', 'In Progress')->firstOrFail();

        // Case 1: All other techs (tech2, tech3) are busy -> releasing must leave ticket Open and NEVER re-assign to tech1
        $this->actingAs($tech1)->post(route('tech.tickets.release', $tech1Ticket))->assertRedirect();

        $tech1Ticket->refresh();
        $this->assertSame('Open', $tech1Ticket->status);
        $this->assertNull($tech1Ticket->tech_id);
        $this->assertSame(0, Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->count());

        // Re-claim tech1Ticket on tech1, and have Admin unassign tech3 so tech3 is Available
        $this->actingAs($tech1)->post(route('tech.tickets.claim', $tech1Ticket))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.tickets.unassign', $tech3Ticket))->assertRedirect(route('admin.dashboard'));

        // Case 2: tech1 releases -> automatically hands off to available tech3 (not back to tech1!)
        $this->actingAs($tech1)->post(route('tech.tickets.release', $tech1Ticket))->assertRedirect();

        $tech1Ticket->refresh();
        $this->assertSame('In Progress', $tech1Ticket->status);
        $this->assertSame($tech3->id, $tech1Ticket->tech_id);
        $this->assertSame(0, Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->count());
    }

    public function test_admin_unassign_returns_ticket_to_open_without_auto_dispatch_frees_tech_and_notifies_them(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $tech1 = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $tech2 = User::where('email', 'tech2@nexusdesk.com')->firstOrFail();

        $tech1Ticket = Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->firstOrFail();
        $tech2Ticket = Ticket::where('tech_id', $tech2->id)->where('status', 'In Progress')->firstOrFail();

        // First unassign tech2 so an available tech exists in the pool
        $this->actingAs($admin)->post(route('admin.tickets.unassign', $tech2Ticket))->assertRedirect(route('admin.dashboard'));

        // Now unassign tech1 while tech2 IS available -> MUST remain Open (NO Auto-Dispatch!)
        $this->actingAs($admin)->post(route('admin.tickets.unassign', $tech1Ticket))->assertRedirect(route('admin.dashboard'));

        $tech1Ticket->refresh();
        $this->assertSame('Open', $tech1Ticket->status);
        $this->assertNull($tech1Ticket->tech_id);
        $this->assertNull($tech1Ticket->assigned_at);
        $this->assertSame(0, Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->count());
        $this->assertSame(1, $tech1->unreadNotifications()->count());

        // Attempting to unassign an already Open ticket is rejected
        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.tickets.unassign', $tech1Ticket))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('ticket');
    }

    public function test_client_cancel_deletes_unassigned_open_ticket_rejects_in_progress_and_enforces_idor_403(): void
    {
        $this->seed(DatabaseSeeder::class);

        $arabBankClient = User::where('email', 'client@arabbank.com')->firstOrFail();
        $zainClient = User::where('email', 'client@zain.jo')->firstOrFail();

        $arabBankOpen = Ticket::where('company_id', $arabBankClient->company_id)
            ->where('status', 'Open')
            ->whereNull('tech_id')
            ->firstOrFail();

        $arabBankInProgress = Ticket::where('company_id', $arabBankClient->company_id)
            ->where('status', 'In Progress')
            ->firstOrFail();

        // 1. Cross-tenant IDOR attempt -> strictly 403 Forbidden
        $this->actingAs($zainClient)
            ->delete(route('client.tickets.destroy', $arabBankOpen))
            ->assertForbidden();
        $this->assertDatabaseHas('tickets', ['id' => $arabBankOpen->id]);

        // 2. Client tries to cancel an In Progress ticket -> blocked with exact concurrency error message
        $this->actingAs($arabBankClient)
            ->delete(route('client.tickets.destroy', $arabBankInProgress))
            ->assertRedirect(route('client.dashboard'))
            ->assertSessionHas('error', 'Cannot cancel this ticket because a technician has already been assigned.');
        $this->assertDatabaseHas('tickets', ['id' => $arabBankInProgress->id]);

        // 3. Client cancels their own unassigned Open ticket -> deleted cleanly
        $this->actingAs($arabBankClient)
            ->delete(route('client.tickets.destroy', $arabBankOpen))
            ->assertRedirect(route('client.dashboard'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('tickets', ['id' => $arabBankOpen->id]);
    }

    public function test_auto_mapped_sla_enforces_120_240_480_server_side_even_when_tampered(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        // Create Gold company with tampered 9999 minutes -> enforces 120
        $this->actingAs($admin)->post(route('admin.companies.store'), [
            'name'                 => 'Tamper Gold Corp',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => 9999,
        ])->assertRedirect(route('admin.companies.index'));

        $company = Company::where('name', 'Tamper Gold Corp')->firstOrFail();
        $this->assertSame(120, (int) $company->sla_response_minutes);

        // Update to Silver with tampered 15 minutes -> enforces 240
        $this->actingAs($admin)->put(route('admin.companies.update', $company), [
            'name'                 => 'Tamper Silver Corp',
            'contract_tier'        => 'Silver',
            'sla_response_minutes' => 15,
        ])->assertRedirect(route('admin.companies.index'));

        $this->assertSame(240, (int) $company->fresh()->sla_response_minutes);

        // Update to Bronze with tampered 30 minutes -> enforces 480
        $this->actingAs($admin)->put(route('admin.companies.update', $company), [
            'name'                 => 'Tamper Bronze Corp',
            'contract_tier'        => 'Bronze',
            'sla_response_minutes' => 30,
        ])->assertRedirect(route('admin.companies.index'));

        $this->assertSame(480, (int) $company->fresh()->sla_response_minutes);
    }

    public function test_company_offboarding_atomically_deletes_sessions_clients_assets_tickets_and_company(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $arabBank = Company::where('name', 'Arab Bank')->firstOrFail();
        $arabBankClient = User::where('email', 'client@arabbank.com')->firstOrFail();
        $tech1 = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();

        // Insert active database session for Arab Bank client
        DB::table('sessions')->insert([
            'id'            => 'sess_arabbank_active_001',
            'user_id'       => $arabBankClient->id,
            'ip_address'    => '127.0.0.1',
            'user_agent'    => 'PHPUnit',
            'payload'       => 'test_payload',
            'last_activity' => time(),
        ]);

        // Confirm tech1 is initially busy on Arab Bank's TCK-0013
        $this->assertSame(1, Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->count());

        $this->actingAs($admin)
            ->delete(route('admin.companies.destroy', $arabBank))
            ->assertRedirect(route('admin.companies.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('companies', ['id' => $arabBank->id]);
        $this->assertDatabaseMissing('users', ['id' => $arabBankClient->id]);
        $this->assertSame(0, Asset::where('company_id', $arabBank->id)->count());
        $this->assertSame(0, Ticket::where('company_id', $arabBank->id)->count());
        $this->assertDatabaseMissing('sessions', ['user_id' => $arabBankClient->id]);

        // Tech1 stays intact and is now freed from the deleted company's In Progress ticket!
        $this->assertDatabaseHas('users', ['id' => $tech1->id]);
        $this->assertSame(0, Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->count());
    }

    public function test_least_workload_tie_breaker_prefers_never_assigned_then_oldest_last_assigned_at(): void
    {
        $company = Company::create([
            'name'                 => 'TieBreak Telecom',
            'contract_tier'        => 'Silver',
            'sla_response_minutes' => 240,
        ]);

        $client = User::create([
            'company_id' => $company->id,
            'name'       => 'TieBreak Client',
            'email'      => 'client@tiebreak.test',
            'password'   => Hash::make('password123'),
            'role'       => 'client',
        ]);

        $techRecent = User::create([
            'name'     => 'Tech Recent',
            'email'    => 'recent@tiebreak.test',
            'password' => Hash::make('password123'),
            'role'     => 'tech',
        ]);

        $techOlder = User::create([
            'name'     => 'Tech Older',
            'email'    => 'older@tiebreak.test',
            'password' => Hash::make('password123'),
            'role'     => 'tech',
        ]);

        $techNever = User::create([
            'name'     => 'Tech Never Assigned',
            'email'    => 'never@tiebreak.test',
            'password' => Hash::make('password123'),
            'role'     => 'tech',
        ]);

        $asset = Asset::create([
            'company_id'    => $company->id,
            'name'          => 'Edge Router',
            'serial_number' => 'TB-RTR-01',
            'category'      => 'Network',
            'status'        => 'Operational',
        ]);

        // Historical resolved tickets (yesterday -> 0 resolved today for all 3 techs!)
        Ticket::create([
            'company_id'     => $company->id,
            'asset_id'       => $asset->id,
            'client_id'      => $client->id,
            'tech_id'        => $techRecent->id,
            'category'       => 'Network',
            'priority'       => 'P2',
            'impact'         => 2,
            'urgency'        => 2,
            'priority_score' => 20,
            'status'         => 'Resolved',
            'description'    => 'Resolved yesterday (more recent assignment).',
            'worklog_notes'  => 'Done.',
            'assigned_at'    => now()->subDay()->subHours(1),
            'resolved_at'    => now()->subDay(),
        ]);

        Ticket::create([
            'company_id'     => $company->id,
            'asset_id'       => $asset->id,
            'client_id'      => $client->id,
            'tech_id'        => $techOlder->id,
            'category'       => 'Network',
            'priority'       => 'P2',
            'impact'         => 2,
            'urgency'        => 2,
            'priority_score' => 20,
            'status'         => 'Resolved',
            'description'    => 'Resolved two days ago (older assignment).',
            'worklog_notes'  => 'Done.',
            'assigned_at'    => now()->subDays(2)->subHours(3),
            'resolved_at'    => now()->subDays(2),
        ]);

        // 1st new ticket -> goes to Tech Never Assigned (null last_assigned_at wins first)
        $this->actingAs($client)->post(route('client.tickets.store'), [
            'category'    => 'Network',
            'asset_id'    => $asset->id,
            'impact'      => 2,
            'urgency'     => 2,
            'description' => 'First tie-break dispatch.',
        ])->assertRedirect(route('client.dashboard'));

        $firstDispatched = Ticket::latest('id')->firstOrFail();
        $this->assertSame($techNever->id, $firstDispatched->tech_id);

        // 2nd new ticket -> goes to Tech Older (older last_assigned_at beats Tech Recent)
        $this->actingAs($client)->post(route('client.tickets.store'), [
            'category'    => 'Network',
            'asset_id'    => $asset->id,
            'impact'      => 2,
            'urgency'     => 2,
            'description' => 'Second tie-break dispatch.',
        ])->assertRedirect(route('client.dashboard'));

        $secondDispatched = Ticket::latest('id')->firstOrFail();
        $this->assertSame($techOlder->id, $secondDispatched->tech_id);
    }

    public function test_ui_hides_priority_formula_and_score_from_client_while_admin_and_tech_render_scores_and_modals(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $tech = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $client = User::where('email', 'client@arabbank.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="live-incident-queue"', false)
            ->assertSee('data-sla-breached="true"', false)
            ->assertSee('openEscalationModal(this)', false)
            ->assertSee('openUnassignModal(this)', false)
            ->assertSee('27/27')
            ->assertSee('+9 aging')
            ->assertSee('Click to filter queue')
            ->assertSee('Showing SLA Breached Only')
            ->assertSee('/live-sync/state', false);

        // Non-dashboard admin page does not include auto-sync poller
        $this->actingAs($admin)
            ->get(route('admin.companies.index'))
            ->assertOk()
            ->assertDontSee('/live-sync/state', false);

        $this->actingAs($tech)
            ->get(route('tech.workspace'))
            ->assertOk()
            ->assertSee('27/27')
            ->assertSee('+9 aging')
            ->assertSee('/live-sync/state', false);

        // Non-dashboard tech page does not include auto-sync poller
        $this->actingAs($tech)
            ->get(route('tech.settings'))
            ->assertOk()
            ->assertDontSee('/live-sync/state', false);

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertDontSee('name="priority"', false)
            ->assertDontSee('Weighted Priority Engine')
            ->assertDontSee('Calculated Priority')
            ->assertDontSee('/27')
            ->assertSee('Priority is assigned automatically by IT Operations')
            ->assertSee('Single User')
            ->assertSee('Minor Slowdown / Workaround')
            ->assertSee('openCancelTicketModal(this)', false)
            ->assertSee('/live-sync/state', false);

        // Non-dashboard client page does not include auto-sync poller
        $this->actingAs($client)
            ->get(route('client.settings'))
            ->assertOk()
            ->assertDontSee('/live-sync/state', false);
    }

    public function test_live_sync_state_requires_auth_returns_valid_hash_and_changes_on_ticket_state_change(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Unauthenticated requests are blocked
        $this->getJson(route('live-sync.state'))->assertUnauthorized();

        $admin = User::where('role', 'admin')->firstOrFail();
        $tech1 = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $arabBankClient = User::where('email', 'client@arabbank.com')->firstOrFail();
        $zainClient = User::where('email', 'client@zain.jo')->firstOrFail();

        // 2. Authenticated users receive a valid 32-character MD5 hash
        $adminInitial = $this->actingAs($admin)->getJson(route('live-sync.state'))->assertOk()->json('hash');
        $techInitial = $this->actingAs($tech1)->getJson(route('live-sync.state'))->assertOk()->json('hash');
        $abClientInitial = $this->actingAs($arabBankClient)->getJson(route('live-sync.state'))->assertOk()->json('hash');
        $zainClientInitial = $this->actingAs($zainClient)->getJson(route('live-sync.state'))->assertOk()->json('hash');

        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', (string) $adminInitial);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', (string) $techInitial);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', (string) $abClientInitial);

        // 3. Trigger a ticket state change (Admin unassigns Arab Bank's TCK-0013 from tech1)
        $activeTicket = Ticket::where('tech_id', $tech1->id)->where('status', 'In Progress')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.tickets.unassign', $activeTicket))->assertRedirect(route('admin.dashboard'));

        $adminAfter = $this->actingAs($admin)->getJson(route('live-sync.state'))->assertOk()->json('hash');
        $techAfter = $this->actingAs($tech1)->getJson(route('live-sync.state'))->assertOk()->json('hash');
        $abClientAfter = $this->actingAs($arabBankClient)->getJson(route('live-sync.state'))->assertOk()->json('hash');
        $zainClientAfter = $this->actingAs($zainClient)->getJson(route('live-sync.state'))->assertOk()->json('hash');

        // Hashes update immediately for Admin, Tech1, and Arab Bank Client, while unrelated Zain Client stays stable
        $this->assertNotSame($adminInitial, $adminAfter);
        $this->assertNotSame($techInitial, $techAfter);
        $this->assertNotSame($abClientInitial, $abClientAfter);
        $this->assertSame($zainClientInitial, $zainClientAfter);
    }
}
