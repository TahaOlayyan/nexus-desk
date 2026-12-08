<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Sprint3AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_consolidated_seeder_counts_and_role_based_login_redirects_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEquals(4, Company::count());
        $this->assertEquals(7, User::count());
        $this->assertEquals(10, Asset::count());
        $this->assertEquals(12, Ticket::count());
        $this->assertEquals(5, Ticket::where('status', 'Open')->whereNull('tech_id')->count());
        $this->assertEquals(1, Ticket::where('status', 'In Progress')->count());
        $this->assertEquals(2, Ticket::where('status', 'Escalated')->count());
        $this->assertEquals(4, Ticket::where('status', 'Resolved')->count());

        $this->post('/login', [
            'email'    => 'admin@nexusdesk.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'email'    => 'tech1@nexusdesk.com',
            'password' => 'password123',
        ])->assertRedirect(route('tech.workspace'));

        $this->post('/logout');

        $this->post('/login', [
            'email'    => 'client@arabbank.com',
            'password' => 'password123',
        ])->assertRedirect(route('client.dashboard'));
    }

    public function test_rbac_blocks_non_admins_from_all_admin_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tech = User::where('role', 'tech')->firstOrFail();
        $client = User::where('role', 'client')->firstOrFail();

        foreach ([$tech, $client] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.dashboard'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.companies.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.assets.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.sla.reports'))->assertForbidden();
        }
    }

    public function test_all_five_admin_pages_and_portals_render_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $tech = User::where('role', 'tech')->firstOrFail();
        $client = User::where('email', 'client@arabbank.com')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Global Operations Command');
        $this->actingAs($admin)->get(route('admin.companies.index'))->assertOk()->assertSee('Arab Bank');
        $this->actingAs($admin)->get(route('admin.assets.index'))->assertOk()->assertSee('Global Asset Inventory');
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('Users &amp; Field Technicians', false);
        $this->actingAs($admin)->get(route('admin.sla.reports', ['days' => 7]))->assertOk();
        $this->actingAs($admin)->get(route('admin.sla.reports', ['days' => 30]))->assertOk();
        $this->actingAs($admin)->get(route('admin.sla.reports', ['days' => 90]))->assertOk();

        // Sprint 1 & 2 portals render cleanly with notification bell, assigned tech visibility & real asset categories
        $this->actingAs($tech)->get(route('tech.workspace'))->assertOk()->assertSee('Notifications');
        $this->actingAs($client)->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('Assigned Tech')
            ->assertSee('Zaid Al-Masri')
            ->assertSee('mailto:tech1@nexusdesk.com', false)
            ->assertSee('Awaiting Dispatch')
            ->assertSee('Escalated (Tier 2 Review)')
            ->assertSee('Resolved by Zaid Al-Masri');
        $this->actingAs($client)->get(route('client.assets'))
            ->assertOk()
            ->assertSee('Cisco Catalyst 9300 Core Switch')
            ->assertSee('Network')
            ->assertSee('Security');
    }

    public function test_companies_assets_and_users_crud_and_self_delete_guard(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Create & Update Company
        $this->actingAs($admin)->post(route('admin.companies.store'), [
            'name'                 => 'Housing Bank',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => 30,
        ])->assertRedirect(route('admin.companies.index'));

        $company = Company::where('name', 'Housing Bank')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.companies.update', $company), [
            'name'                 => 'Housing Bank HQ',
            'contract_tier'        => 'Silver',
            'sla_response_minutes' => 90,
        ])->assertRedirect(route('admin.companies.index'));

        $this->assertDatabaseHas('companies', [
            'id'                   => $company->id,
            'name'                 => 'Housing Bank HQ',
            'contract_tier'        => 'Silver',
            'sla_response_minutes' => 90,
        ]);

        // 2. Create & Update Asset (including Security category & Operational/Faulty status)
        $this->actingAs($admin)->post(route('admin.assets.store'), [
            'company_id'    => $company->id,
            'name'          => 'CrowdStrike Falcon Sensor Appliance',
            'serial_number' => 'HB-SEC-9901',
            'category'      => 'Security',
            'status'        => 'Operational',
        ])->assertRedirect(route('admin.assets.index'));

        $asset = Asset::where('serial_number', 'HB-SEC-9901')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.assets.update', $asset), [
            'company_id'    => $company->id,
            'name'          => 'CrowdStrike Falcon Sensor Appliance v2',
            'serial_number' => 'HB-SEC-9901',
            'category'      => 'Security',
            'status'        => 'Faulty',
        ])->assertRedirect(route('admin.assets.index'));

        $this->assertDatabaseHas('assets', [
            'id'       => $asset->id,
            'category' => 'Security',
            'status'   => 'Faulty',
        ]);

        // 3. Create Users: Client requires company_id; Tech forces company_id = null
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name'     => 'Missing Company Client',
            'email'    => 'badclient@test.com',
            'password' => 'password123',
            'role'     => 'client',
        ])->assertSessionHasErrors('company_id');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name'       => 'New Tech Engineer',
            'email'      => 'newtech@nexusdesk.com',
            'password'   => 'secret1234',
            'role'       => 'tech',
            'company_id' => $company->id,
        ])->assertRedirect(route('admin.users.index'));

        $newTech = User::where('email', 'newtech@nexusdesk.com')->firstOrFail();
        $this->assertNull($newTech->company_id);
        $this->assertTrue(Hash::check('secret1234', $newTech->password));

        // 4. Admin cannot delete own account, but can delete another user
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHasErrors('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $newTech))->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $newTech->id]);
    }

    public function test_unified_notifications_across_all_five_ticket_lifecycle_events_and_zero_idor(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $tech1 = User::where('email', 'tech1@nexusdesk.com')->firstOrFail();
        $tech2 = User::where('email', 'tech2@nexusdesk.com')->firstOrFail();
        $client = User::where('email', 'client@arabbank.com')->firstOrFail();
        $asset = Asset::where('company_id', $client->company_id)->firstOrFail();

        // 1. Client creates ticket -> notifies admin
        $this->actingAs($client)->post(route('client.tickets.store'), [
            'category'    => 'Network',
            'asset_id'    => $asset->id,
            'priority'    => 'P1',
            'description' => 'Primary MPLS link down across main headquarters.',
        ])->assertRedirect(route('client.dashboard'));

        $ticket = Ticket::latest('id')->firstOrFail();
        $this->assertEquals(1, $admin->unreadNotifications()->count());

        // 2. Available tech (tech2) claims ticket -> notifies client
        $this->actingAs($tech2)->post(route('tech.tickets.claim', $ticket))->assertRedirect();
        $this->assertEquals(1, $client->unreadNotifications()->count());

        // 3. Tech2 escalates ticket -> unlocks tech2 and notifies admin
        $this->actingAs($tech2)->post(route('tech.tickets.escalate', $ticket), [
            'escalation_reason' => 'Requires BGP upstream peer reset from Tier 2 core engineering.',
        ])->assertRedirect(route('tech.workspace'));
        $this->assertEquals(2, $admin->unreadNotifications()->count());

        // 4. Admin force-assigns ticket -> rejects client user, accepts tech2, notifies tech2 + client
        $this->actingAs($admin)->post(route('admin.tickets.assign', $ticket), [
            'tech_id' => $client->id,
        ])->assertSessionHasErrors('tech_id');

        $this->actingAs($admin)->post(route('admin.tickets.assign', $ticket), [
            'tech_id' => $tech2->id,
        ])->assertRedirect(route('admin.dashboard'));

        $ticket->refresh();
        $this->assertEquals($tech2->id, $ticket->tech_id);
        $this->assertEquals('In Progress', $ticket->status);
        $this->assertNotNull($ticket->assigned_at);
        $this->assertEquals(1, $tech2->unreadNotifications()->count());
        $this->assertEquals(2, $client->unreadNotifications()->count());

        // 5. Tech2 resolves ticket -> notifies client + admin
        $this->actingAs($tech2)->post(route('tech.tickets.resolve', $ticket), [
            'root_cause'    => 'ISP route-map filter typo',
            'actions_taken' => ['Reconfigured Network / VLAN'],
            'worklog_notes' => 'Coordinated with carrier NOC and restored BGP prefix advertisements.',
        ])->assertRedirect(route('tech.workspace'));

        $this->assertEquals(3, $client->unreadNotifications()->count());
        $this->assertEquals(3, $admin->unreadNotifications()->count());

        // Zero IDOR on notifications: client cannot mark admin's notification as read
        $adminNotification = $admin->unreadNotifications()->firstOrFail();
        $this->actingAs($client)
            ->post(route('notifications.read', $adminNotification->id))
            ->assertNotFound();

        // Admin marks single notification as read -> redirects to url
        $this->actingAs($admin)
            ->post(route('notifications.read', $adminNotification->id))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertEquals(2, $admin->unreadNotifications()->count());

        // Admin marks all remaining notifications as read
        $this->actingAs($admin)
            ->post(route('notifications.readAll'))
            ->assertRedirect();
        $this->assertEquals(0, $admin->unreadNotifications()->count());
    }
}
