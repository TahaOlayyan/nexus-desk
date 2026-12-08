<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // =====================================================================
        // 1. Enterprise Companies (4 Tenants — Balanced SLA Tiers)
        // =====================================================================
        $arabBank = Company::create([
            'name'                 => 'Arab Bank',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => 120,
        ]);

        $zain = Company::create([
            'name'                 => 'Zain Jordan',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => 180,
        ]);

        $orange = Company::create([
            'name'                 => 'Orange Jordan',
            'contract_tier'        => 'Silver',
            'sla_response_minutes' => 240,
        ]);

        $nova = Company::create([
            'name'                 => 'Nova',
            'contract_tier'        => 'Bronze',
            'sla_response_minutes' => 480,
        ]);

        // =====================================================================
        // 2. Users (8 Accounts — 1 Admin, 3 Field Techs, 4 Tenant Clients)
        // =====================================================================
        User::create([
            'company_id' => null,
            'name'       => 'Taha Olayan',
            'email'      => 'admin@nexusdesk.com',
            'password'   => $password,
            'role'       => 'admin',
        ]);

        $tech1 = User::create([
            'company_id' => null,
            'name'       => 'Zaid Al-Masri',
            'email'      => 'tech1@nexusdesk.com',
            'password'   => $password,
            'role'       => 'tech',
        ]);

        $tech2 = User::create([
            'company_id' => null,
            'name'       => 'Mohammad Khoury',
            'email'      => 'tech2@nexusdesk.com',
            'password'   => $password,
            'role'       => 'tech',
        ]);

        $tech3 = User::create([
            'company_id' => null,
            'name'       => 'Tariq Al-Omari',
            'email'      => 'tech3@nexusdesk.com',
            'password'   => $password,
            'role'       => 'tech',
        ]);

        $arabBankClient = User::create([
            'company_id' => $arabBank->id,
            'name'       => 'Ahmad Mansour',
            'email'      => 'client@arabbank.com',
            'password'   => $password,
            'role'       => 'client',
        ]);

        $zainClient = User::create([
            'company_id' => $zain->id,
            'name'       => 'Sara Al-Khatib',
            'email'      => 'client@zain.jo',
            'password'   => $password,
            'role'       => 'client',
        ]);

        $orangeClient = User::create([
            'company_id' => $orange->id,
            'name'       => 'Rami Haddad',
            'email'      => 'client@orange.jo',
            'password'   => $password,
            'role'       => 'client',
        ]);

        $novaClient = User::create([
            'company_id' => $nova->id,
            'name'       => 'Omar Nasser',
            'email'      => 'client@nova.jo',
            'password'   => $password,
            'role'       => 'client',
        ]);

        // =====================================================================
        // 3. Enterprise Assets (12 Total — 3 per Company, All Categories & Statuses)
        // =====================================================================
        // Arab Bank (3)
        $abSwitch = Asset::create([
            'company_id'    => $arabBank->id,
            'name'          => 'Cisco Catalyst 9300 Core Switch',
            'serial_number' => 'AB-CSCO-9300-01',
            'category'      => 'Network',
            'status'        => 'Operational',
        ]);

        $abExadata = Asset::create([
            'company_id'    => $arabBank->id,
            'name'          => 'Oracle Exadata DB Server',
            'serial_number' => 'AB-ORCL-EXA-02',
            'category'      => 'Hardware',
            'status'        => 'Operational',
        ]);

        $abFirewall = Asset::create([
            'company_id'    => $arabBank->id,
            'name'          => 'Palo Alto PA-3220 Firewall',
            'serial_number' => 'AB-PALO-3220-03',
            'category'      => 'Security',
            'status'        => 'Maintenance',
        ]);

        // Zain Jordan (3)
        $znFirewall = Asset::create([
            'company_id'    => $zain->id,
            'name'          => 'FortiGate 600F Next-Gen Firewall',
            'serial_number' => 'ZN-FGT-600F-01',
            'category'      => 'Security',
            'status'        => 'Operational',
        ]);

        $znServer = Asset::create([
            'company_id'    => $zain->id,
            'name'          => 'Dell PowerEdge R750 Rack Server',
            'serial_number' => 'ZN-DELL-R750-02',
            'category'      => 'Hardware',
            'status'        => 'Operational',
        ]);

        $znErp = Asset::create([
            'company_id'    => $zain->id,
            'name'          => 'Core Billing ERP Suite',
            'serial_number' => 'ZN-SOFT-ERP-03',
            'category'      => 'Software',
            'status'        => 'Faulty',
        ]);

        // Orange Jordan (3)
        $orRouter = Asset::create([
            'company_id'    => $orange->id,
            'name'          => 'Juniper MX480 Edge Router',
            'serial_number' => 'OR-JNP-MX480-01',
            'category'      => 'Network',
            'status'        => 'Operational',
        ]);

        $orProliant = Asset::create([
            'company_id'    => $orange->id,
            'name'          => 'HPE ProLiant DL380 Gen10',
            'serial_number' => 'OR-HPE-DL380-02',
            'category'      => 'Hardware',
            'status'        => 'Maintenance',
        ]);

        $orUmbrella = Asset::create([
            'company_id'    => $orange->id,
            'name'          => 'Cisco Umbrella DNS Gateway',
            'serial_number' => 'OR-CSCO-DNS-03',
            'category'      => 'Security',
            'status'        => 'Operational',
        ]);

        // Nova (3)
        $nvPbx = Asset::create([
            'company_id'    => $nova->id,
            'name'          => 'Avaya IP Office Call Center PBX',
            'serial_number' => 'NV-AVY-PBX-01',
            'category'      => 'Network',
            'status'        => 'Operational',
        ]);

        $nvCrm = Asset::create([
            'company_id'    => $nova->id,
            'name'          => 'Agent CRM Workstation Server',
            'serial_number' => 'NV-CRM-SRV-02',
            'category'      => 'Software',
            'status'        => 'Operational',
        ]);

        $nvUps = Asset::create([
            'company_id'    => $nova->id,
            'name'          => 'APC Smart-UPS 5000VA Rack',
            'serial_number' => 'NV-APC-UPS-03',
            'category'      => 'Hardware',
            'status'        => 'Faulty',
        ]);

        // =====================================================================
        // 4. Realistic Tickets (14 Total — Chronological IDs & Relative Timestamps)
        //    - 7 Resolved across 90d (2), 30d (2), and 7d (3, incl. 1 SLA Breach)
        //    - 2 Escalated (Arab Bank P1 Breached + Orange Jordan P2 Healthy)
        //    - 4 Open Unassigned (1 per company, fresh & unbreached)
        //    - 1 In Progress (TCK-0013 on tech1; tech2 & tech3 start Available -> 2/3)
        // =====================================================================

        // --- Bucket 3: 2 Resolved Tickets (42–65 days ago, both SLA-met) ---
        // TCK-0001
        $this->seedTicket([
            'company_id'    => $nova->id,
            'asset_id'      => $nvPbx->id,
            'client_id'     => $novaClient->id,
            'tech_id'       => $tech3->id,
            'category'      => 'Network',
            'priority'      => 'P3',
            'status'        => 'Resolved',
            'description'   => 'Inbound toll-free SIP trunk channels failing registration after scheduled carrier maintenance.',
            'root_cause'    => 'Stale SIP registration bindings cached on PBX session border gateway.',
            'actions_taken' => [
                'Restarted Hardware / Service',
                'Cleared Cache / Reset Application',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Flushed stale SIP NAT bindings on Avaya IP Office gateway, restarted trunk signaling service, and verified concurrent inbound/outbound test calls.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(62)->subMinutes(125),
            'resolved_at'   => now()->subDays(62)->subMinutes(70),
        ], now()->subDays(62)->subMinutes(145));

        // TCK-0002
        $this->seedTicket([
            'company_id'    => $orange->id,
            'asset_id'      => $orUmbrella->id,
            'client_id'     => $orangeClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Network',
            'priority'      => 'P2',
            'status'        => 'Resolved',
            'description'   => 'Enterprise branch DNS recursive queries timing out intermittently through regional Umbrella gateway.',
            'root_cause'    => 'Corrupted local DNS forwarder cache on primary Umbrella virtual appliance.',
            'actions_taken' => [
                'Cleared Cache / Reset Application',
                'Reconfigured Network / VLAN',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Purged DNS resolver cache, verified upstream policy sync with Cisco Umbrella cloud dashboard, and confirmed sub-12ms recursive lookup latency.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(46)->subMinutes(115),
            'resolved_at'   => now()->subDays(46)->subMinutes(50),
        ], now()->subDays(46)->subMinutes(135));

        // --- Bucket 2: 2 Resolved Tickets (12–22 days ago, both SLA-met) ---
        // TCK-0003
        $this->seedTicket([
            'company_id'    => $arabBank->id,
            'asset_id'      => $abExadata->id,
            'client_id'     => $arabBankClient->id,
            'tech_id'       => $tech3->id,
            'category'      => 'Hardware',
            'priority'      => 'P2',
            'status'        => 'Resolved',
            'description'   => 'Predictive failure warning raised on redundant hot-swap cooling fan module #4 inside Exadata storage cell.',
            'root_cause'    => 'Bearing degradation on chassis fan assembly #4 triggering RPM drop alert.',
            'actions_taken' => [
                'On-Site Physical Inspection',
                'Replaced Faulty Cable / Component',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Hot-swapped fan module #4 with zero database downtime, verified ILOM thermal telemetry stabilized at 34C, and cleared chassis warning LED.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(20)->subMinutes(88),
            'resolved_at'   => now()->subDays(20)->subMinutes(30),
        ], now()->subDays(20)->subMinutes(100));

        // TCK-0004
        $this->seedTicket([
            'company_id'    => $zain->id,
            'asset_id'      => $znServer->id,
            'client_id'     => $zainClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Hardware',
            'priority'      => 'P2',
            'status'        => 'Resolved',
            'description'   => 'Subscriber provisioning host dropping SNMP health monitoring traps during high disk I/O bursts.',
            'root_cause'    => 'Outdated iDRAC9 lifecycle controller firmware causing SNMP agent stalls.',
            'actions_taken' => [
                'Updated Firmware / Drivers',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Applied Dell iDRAC9 firmware bundle v7.00.30, validated RAID array write-back caching, and confirmed continuous SNMP telemetry to NOC.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(14)->subMinutes(115),
            'resolved_at'   => now()->subDays(14)->subMinutes(45),
        ], now()->subDays(14)->subMinutes(130));

        // --- Bucket 1: 3 Resolved Tickets (2–5 days ago; 2 SLA-met, 1 SLA-breached) ---
        // TCK-0005 (Zain Jordan Core Billing ERP — SLA Breached for Recent Breach Log)
        $this->seedTicket([
            'company_id'    => $zain->id,
            'asset_id'      => $znErp->id,
            'client_id'     => $zainClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Software',
            'priority'      => 'P1',
            'status'        => 'Resolved',
            'description'   => 'Core Billing ERP batch rating service returning HTTP 503 timeouts during monthly subscriber invoice cycle.',
            'root_cause'    => 'Database connection pool exhaustion caused by unindexed billing reconciliation query.',
            'actions_taken' => [
                'Restarted Hardware / Service',
                'Cleared Cache / Reset Application',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Captured thread dump, recycled stalled ERP billing workers, enforced 30s pool timeout cap, and verified complete invoice queue drain.',
            'sla_breached'  => true, // 235m elapsed > 180m Gold SLA (+55m overdue)
            'assigned_at'   => now()->subDays(5)->subMinutes(195),
            'resolved_at'   => now()->subDays(5)->subMinutes(40),
        ], now()->subDays(5)->subMinutes(275));

        // TCK-0006
        $this->seedTicket([
            'company_id'    => $nova->id,
            'asset_id'      => $nvCrm->id,
            'client_id'     => $novaClient->id,
            'tech_id'       => $tech3->id,
            'category'      => 'Software',
            'priority'      => 'P3',
            'status'        => 'Resolved',
            'description'   => 'Supervisor live call-queue widget failing to push real-time agent wrap-up status updates.',
            'root_cause'    => 'Expired internal TLS certificate on CRM WebSocket notification broker.',
            'actions_taken' => [
                'Updated Firmware / Drivers',
                'Restarted Hardware / Service',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Renewed internal PKI certificate on CRM broker service, restarted WebSocket daemon, and validated real-time supervisor queue telemetry.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(3)->subMinutes(100),
            'resolved_at'   => now()->subDays(3)->subMinutes(55),
        ], now()->subDays(3)->subMinutes(115));

        // TCK-0007 (Arab Bank Resolved by Zaid Al-Masri)
        $this->seedTicket([
            'company_id'    => $arabBank->id,
            'asset_id'      => $abSwitch->id,
            'client_id'     => $arabBankClient->id,
            'tech_id'       => $tech1->id,
            'category'      => 'Network',
            'priority'      => 'P1',
            'status'        => 'Resolved',
            'description'   => '10G fiber trunk link between core distribution switch and payment gateway VLAN 40 dropped unexpectedly.',
            'root_cause'    => 'Degraded 10G SFP+ optical transceiver on TenGigabitEthernet1/1/1.',
            'actions_taken' => [
                'Replaced Faulty Cable / Component',
                'Reconfigured Network / VLAN',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Measured optical Rx power at -24.8 dBm. Swapped faulty SFP+ transceiver, verified DOM light levels (-2.9 dBm), and confirmed 0% packet loss over 20 minutes.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(2)->subMinutes(82),
            'resolved_at'   => now()->subDays(2)->subMinutes(34),
        ], now()->subDays(2)->subMinutes(95));

        // --- 2 Escalated Tickets (Highlighted at Top of Admin Live Queue) ---
        // TCK-0008 (Arab Bank — P1 SLA Breached)
        $this->seedTicket([
            'company_id'    => $arabBank->id,
            'asset_id'      => $abFirewall->id,
            'client_id'     => $arabBankClient->id,
            'tech_id'       => $tech1->id,
            'category'      => 'Network',
            'priority'      => 'P1',
            'status'        => 'Escalated',
            'description'   => 'Active/passive HA perimeter firewall cluster entered split-brain condition following security profile push.',
            'worklog_notes' => '[ESCALATED BY Zaid Al-Masri]: HA1/HA2 heartbeat link verified physically intact; control-plane failover daemon unresponsive. Requires Tier 2 vendor intervention.',
            'sla_breached'  => true, // 175m elapsed > 120m Gold SLA (+55m overdue)
            'assigned_at'   => now()->subMinutes(155),
        ], now()->subMinutes(175));

        // TCK-0009 (Orange Jordan — P2 Unbreached)
        $this->seedTicket([
            'company_id'    => $orange->id,
            'asset_id'      => $orProliant->id,
            'client_id'     => $orangeClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Hardware',
            'priority'      => 'P2',
            'status'        => 'Escalated',
            'description'   => 'Virtualization host reporting degraded RAID storage controller warning on drive bay 3.',
            'worklog_notes' => '[ESCALATED BY Mohammad Khoury]: RAID controller firmware mismatch detected on bay 3; awaiting Tier 2 approval before flashing.',
            'sla_breached'  => false, // 110m elapsed <= 240m Silver SLA
            'assigned_at'   => now()->subMinutes(95),
        ], now()->subMinutes(110));

        // --- 4 Fresh Open Unassigned Tickets (1 per Company) & 1 In Progress ---
        // TCK-0010 (Arab Bank — Open P3, 90m ago)
        $this->seedTicket([
            'company_id'   => $arabBank->id,
            'asset_id'     => $abExadata->id,
            'client_id'    => $arabBankClient->id,
            'tech_id'      => null,
            'category'     => 'Hardware',
            'priority'     => 'P3',
            'status'       => 'Open',
            'description'  => 'Quarterly Exadata storage cell flash-cache telemetry flagged slot 6 approaching preventive replacement threshold.',
            'sla_breached' => false,
        ], now()->subMinutes(90));

        // TCK-0011 (Nova — Open P2, 75m ago)
        $this->seedTicket([
            'company_id'   => $nova->id,
            'asset_id'     => $nvUps->id,
            'client_id'    => $novaClient->id,
            'tech_id'      => null,
            'category'     => 'Hardware',
            'priority'     => 'P2',
            'status'       => 'Open',
            'description'  => 'Rack Smart-UPS switched briefly to battery bypass during utility sag; self-test now reporting reduced battery cartridge runtime.',
            'sla_breached' => false,
        ], now()->subMinutes(75));

        // TCK-0012 (Orange Jordan — Open P2, 55m ago)
        $this->seedTicket([
            'company_id'   => $orange->id,
            'asset_id'     => $orRouter->id,
            'client_id'    => $orangeClient->id,
            'tech_id'      => null,
            'category'     => 'Network',
            'priority'     => 'P2',
            'status'       => 'Open',
            'description'  => 'OSPF neighbor adjacency flapping intermittently on regional distribution interface xe-0/1/2 causing minor MPLS rerouting jitter.',
            'sla_breached' => false,
        ], now()->subMinutes(55));

        // TCK-0013 (Arab Bank — 1 In Progress on tech1 Zaid Al-Masri -> Focus Mode Demo)
        $this->seedTicket([
            'company_id'   => $arabBank->id,
            'asset_id'     => $abSwitch->id,
            'client_id'    => $arabBankClient->id,
            'tech_id'      => $tech1->id,
            'category'     => 'Network',
            'priority'     => 'P1',
            'status'       => 'In Progress',
            'description'  => 'Primary core switch uplink trunk experiencing intermittent CRC errors and packet loss on ATM settlement VLAN 40. Live optical power verification and port diagnostics underway.',
            'sla_breached' => false,
            'assigned_at'  => now()->subMinutes(35),
        ], now()->subMinutes(45));

        // TCK-0014 (Zain Jordan — Open P1, 25m ago)
        $this->seedTicket([
            'company_id'   => $zain->id,
            'asset_id'     => $znFirewall->id,
            'client_id'    => $zainClient->id,
            'tech_id'      => null,
            'category'     => 'Network',
            'priority'     => 'P1',
            'status'       => 'Open',
            'description'  => 'Site-to-site IPsec VPN tunnel between Amman HQ and disaster recovery datacenter dropping Phase-2 SA negotiations under peak traffic.',
            'sla_breached' => false,
        ], now()->subMinutes(25));
    }

    /**
     * Persist a ticket with explicit relative historical created_at & updated_at timestamps.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function seedTicket(array $attributes, Carbon $createdAt): Ticket
    {
        $ticket = new Ticket($attributes);
        $ticket->created_at = $createdAt;
        $ticket->updated_at = $attributes['resolved_at'] ?? $attributes['assigned_at'] ?? $createdAt;
        $ticket->save();

        return $ticket;
    }
}
