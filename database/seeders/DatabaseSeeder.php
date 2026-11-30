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
        // 1. Companies (4 Tenants — Balanced SLA Tiers)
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
        // 2. Users (7 Accounts — 1 Admin, 2 Field Techs, 4 Tenant Clients)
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
        // 3. Assets (10 Total Across All Categories & Statuses)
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

        // Orange Jordan (2)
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

        // Nova (2)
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

        // =====================================================================
        // 4. Tickets (12 Total — Strictly Obeying Single-Ticket Lock)
        //    - 5 Open (Unassigned across all 4 companies, 25m to 6h ago)
        //    - 1 In Progress (TCK-0006 assigned to tech1; tech2 starts Available)
        //    - 2 Escalated (1 Arab Bank SLA Breached, 1 Orange Jordan)
        //    - 4 Resolved (1 per company, split across tech1 & tech2, 1 Breached)
        // =====================================================================

        // --- A. 5 Open Unassigned Tickets (IDs 1–5) ---
        $this->seedTicket([
            'company_id'   => $arabBank->id,
            'asset_id'     => $abSwitch->id,
            'client_id'    => $arabBankClient->id,
            'tech_id'      => null,
            'category'     => 'Network',
            'priority'     => 'P1',
            'status'       => 'Open',
            'description'  => 'BGP peering session flapping intermittently on primary WAN uplink affecting ATM settlement traffic.',
            'sla_breached' => false,
        ], now()->subMinutes(95));

        $this->seedTicket([
            'company_id'   => $zain->id,
            'asset_id'     => $znErp->id,
            'client_id'    => $zainClient->id,
            'tech_id'      => null,
            'category'     => 'Software',
            'priority'     => 'P1',
            'status'       => 'Open',
            'description'  => 'Core Billing ERP batch rating service throwing HTTP 503 timeouts during subscriber invoice generation.',
            'sla_breached' => true, // 6h elapsed > 180m Gold SLA
        ], now()->subHours(6));

        $this->seedTicket([
            'company_id'   => $orange->id,
            'asset_id'     => $orRouter->id,
            'client_id'    => $orangeClient->id,
            'tech_id'      => null,
            'category'     => 'Network',
            'priority'     => 'P2',
            'status'       => 'Open',
            'description'  => 'OSPF neighbor adjacency dropping periodically on regional distribution interface xe-0/1/2.',
            'sla_breached' => false,
        ], now()->subHours(3));

        $this->seedTicket([
            'company_id'   => $zain->id,
            'asset_id'     => $znFirewall->id,
            'client_id'    => $zainClient->id,
            'tech_id'      => null,
            'category'     => 'Network',
            'priority'     => 'P2',
            'status'       => 'Open',
            'description'  => 'Site-to-site IPsec VPN tunnel experiencing intermittent packet loss between Amman HQ and disaster recovery site.',
            'sla_breached' => false,
        ], now()->subMinutes(110));

        $this->seedTicket([
            'company_id'   => $nova->id,
            'asset_id'     => $nvCrm->id,
            'client_id'    => $novaClient->id,
            'tech_id'      => null,
            'category'     => 'Software',
            'priority'     => 'P3',
            'status'       => 'Open',
            'description'  => 'Supervisor live call-queue dashboard widget failing to auto-refresh agent wrap-up metrics.',
            'sla_breached' => false,
        ], now()->subMinutes(25));

        // --- B. 1 In Progress Ticket (TCK-0006 on tech1; tech2 has 0 In Progress) ---
        $this->seedTicket([
            'company_id'   => $arabBank->id,
            'asset_id'     => $abExadata->id,
            'client_id'    => $arabBankClient->id,
            'tech_id'      => $tech1->id,
            'category'     => 'Hardware',
            'priority'     => 'P1',
            'status'       => 'In Progress',
            'description'  => 'Redundant hot-swap power supply unit #2 fault alarm triggered on primary Exadata storage cell. Immediate PSU module verification and cell health check required.',
            'sla_breached' => false,
            'assigned_at'  => now()->subMinutes(50),
        ], now()->subMinutes(85));

        // --- C. 2 Escalated Tickets (Arab Bank + Orange Jordan, 1 SLA Breached) ---
        $this->seedTicket([
            'company_id'    => $arabBank->id,
            'asset_id'      => $abFirewall->id,
            'client_id'     => $arabBankClient->id,
            'tech_id'       => $tech1->id,
            'category'      => 'Network',
            'priority'      => 'P1',
            'status'        => 'Escalated',
            'description'   => 'HA active/passive cluster split-brain detected on perimeter firewall after security profile push.',
            'worklog_notes' => '[ESCALATED BY Zaid Al-Masri]: Verified HA1/HA2 heartbeat links physically intact; control-plane daemon crashing on passive node. Escalating for Senior Security Architect intervention.',
            'sla_breached'  => true, // 5h elapsed > 120m Gold SLA
            'assigned_at'   => now()->subMinutes(260),
        ], now()->subHours(5));

        $this->seedTicket([
            'company_id'    => $orange->id,
            'asset_id'      => $orProliant->id,
            'client_id'     => $orangeClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Hardware',
            'priority'      => 'P2',
            'status'        => 'Escalated',
            'description'   => 'Virtualization host reporting uncorrectable ECC memory machine-check exceptions on DIMM slots A2 and B2.',
            'worklog_notes' => '[ESCALATED BY Mohammad Khoury]: Reseated DDR4 ECC modules and ran iLO hardware diagnostics; memory controller channel B still logging errors. Requires vendor RMA motherboard replacement.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subMinutes(160),
        ], now()->subMinutes(195));

        // --- D. 4 Resolved Tickets (1 per company, split between tech1 & tech2, 1 SLA Breached) ---
        $this->seedTicket([
            'company_id'    => $arabBank->id,
            'asset_id'      => $abSwitch->id,
            'client_id'     => $arabBankClient->id,
            'tech_id'       => $tech1->id,
            'category'      => 'Network',
            'priority'      => 'P1',
            'status'        => 'Resolved',
            'description'   => '10G trunk link between core switch and payment gateway VLAN 40 dropped unexpectedly.',
            'root_cause'    => 'Degraded 10G SFP+ optical transceiver on TenGigabitEthernet1/1/1.',
            'actions_taken' => [
                'Replaced Faulty Cable / Component',
                'Reconfigured Network / VLAN',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Measured optical Rx power at -24.8 dBm. Swapped faulty SFP+ module, verified DOM light levels (-2.9 dBm), and confirmed 0% packet loss over 20 minutes.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(2)->subMinutes(78),
            'resolved_at'   => now()->subDays(2)->subMinutes(33),
        ], now()->subDays(2)->subMinutes(90));

        $this->seedTicket([
            'company_id'    => $zain->id,
            'asset_id'      => $znServer->id,
            'client_id'     => $zainClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Hardware',
            'priority'      => 'P2',
            'status'        => 'Resolved',
            'description'   => 'Subscriber provisioning database host suffering severe disk write latency spikes.',
            'root_cause'    => 'RAID PERC H755 controller cache battery failure forcing write-through disk mode.',
            'actions_taken' => [
                'On-Site Physical Inspection',
                'Replaced Faulty Cable / Component',
                'Updated Firmware / Drivers',
            ],
            'worklog_notes' => 'Replaced failed RAID controller battery pack during maintenance window, upgraded PERC firmware to v52.16, and restored write-back array caching.',
            'sla_breached'  => true, // 225m total > 180m Gold SLA
            'assigned_at'   => now()->subDays(5)->subMinutes(150),
            'resolved_at'   => now()->subDays(5)->subMinutes(35),
        ], now()->subDays(5)->subMinutes(260));

        $this->seedTicket([
            'company_id'    => $orange->id,
            'asset_id'      => $orRouter->id,
            'client_id'     => $orangeClient->id,
            'tech_id'       => $tech1->id,
            'category'      => 'Network',
            'priority'      => 'P2',
            'status'        => 'Resolved',
            'description'   => 'Enterprise MPLS customer /24 prefix not propagating to regional peering POP.',
            'root_cause'    => 'Outbound BGP prefix-list missing newly provisioned customer subnet.',
            'actions_taken' => [
                'Reconfigured Network / VLAN',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Updated prefix-list policy statement on MX480 edge router, applied soft BGP route refresh, and validated full prefix reachability.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(14)->subMinutes(120),
            'resolved_at'   => now()->subDays(14)->subMinutes(65),
        ], now()->subDays(14)->subMinutes(140));

        $this->seedTicket([
            'company_id'    => $nova->id,
            'asset_id'      => $nvPbx->id,
            'client_id'     => $novaClient->id,
            'tech_id'       => $tech2->id,
            'category'      => 'Network',
            'priority'      => 'P3',
            'status'        => 'Resolved',
            'description'   => 'Inbound toll-free SIP trunk channels failing registration after carrier maintenance.',
            'root_cause'    => 'Stale SIP registration bindings cached on PBX session border gateway.',
            'actions_taken' => [
                'Restarted Hardware / Service',
                'Cleared Cache / Reset Application',
                'Ran Diagnostic Health Check',
            ],
            'worklog_notes' => 'Flushed stale SIP NAT bindings on Avaya IP Office gateway, restarted trunk signaling service, and verified concurrent inbound/outbound test calls.',
            'sla_breached'  => false,
            'assigned_at'   => now()->subDays(45)->subMinutes(130),
            'resolved_at'   => now()->subDays(45)->subMinutes(90),
        ], now()->subDays(45)->subMinutes(160));
    }

    /**
     * Persist a ticket with explicit historical created_at & updated_at timestamps.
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
