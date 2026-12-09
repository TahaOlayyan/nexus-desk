<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Company;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PriorityScoringService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private PriorityScoringService $scoringService;

    public function __construct()
    {
        $this->scoringService = new PriorityScoringService();
    }

    public function run(): void
    {
        $password = Hash::make('password123');

        // =====================================================================
        // 1. Enterprise Companies (4 Tenants — Strictly Auto-Mapped Tier SLAs)
        // =====================================================================
        $arabBank = Company::create([
            'name'                 => 'Arab Bank',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => Company::slaForTier('Gold'), // 120m
        ]);

        $zain = Company::create([
            'name'                 => 'Zain Jordan',
            'contract_tier'        => 'Gold',
            'sla_response_minutes' => Company::slaForTier('Gold'), // 120m
        ]);

        $orange = Company::create([
            'name'                 => 'Orange Jordan',
            'contract_tier'        => 'Silver',
            'sla_response_minutes' => Company::slaForTier('Silver'), // 240m
        ]);

        $nova = Company::create([
            'name'                 => 'Nova',
            'contract_tier'        => 'Bronze',
            'sla_response_minutes' => Company::slaForTier('Bronze'), // 480m
        ]);

        // =====================================================================
        // 2. Users (8 Clean Accounts — 1 Admin, 3 Field Techs, 4 Tenant Clients)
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
        // 4. Authentic Weighted Tickets (16 Total — Demo-Ready Dispatch State)
        //    - 7 Resolved across 90d (2), 30d (2), and 7d/Today (3, incl. 1 Breach)
        //      * Today's Resolved Workload: tech3 = 0, tech1 = 1, tech2 = 2
        //    - 2 Escalated (Rich multi-line notes; TCK-0008 SLA Breached)
        //    - 4 Open Unassigned (1 per company; TCK-0010 P2 SLA-aged above fresh P1 TCK-0014)
        //    - 3 In Progress (1 per tech -> all 3 techs start Busy -> 0 / 3 Available)
        // =====================================================================

        // Ensure "resolved today" timestamps stay >= startOfDay() even if seeded right after midnight
        $startOfToday = now()->startOfDay();
        $secondsIntoToday = max(120, (int) $startOfToday->diffInSeconds(now(), false));
        $todayTimestamp = function (int $preferredMinutesAgo, float $midnightFraction) use ($startOfToday, $secondsIntoToday): Carbon {
            $candidate = now()->subMinutes($preferredMinutesAgo);
            if ($candidate->gte($startOfToday)) {
                return $candidate;
            }

            return $startOfToday->copy()->addSeconds(max(10, (int) floor($secondsIntoToday * $midnightFraction)));
        };

        // --- 90d Window: 2 Resolved Tickets (46–62 days ago) ---
        // TCK-0001 (Nova — P3 · 13/27, resolved by tech3)
        $this->seedScoredTicket(
            company: $nova,
            asset: $nvPbx,
            impact: 1,
            urgency: 1,
            attributes: [
                'client_id'     => $novaClient->id,
                'tech_id'       => $tech3->id,
                'category'      => 'Network',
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
            ],
            createdAt: now()->subDays(62)->subMinutes(145),
        );

        // TCK-0002 (Orange Jordan — P2 · 20/27, resolved by tech2)
        $this->seedScoredTicket(
            company: $orange,
            asset: $orUmbrella,
            impact: 2,
            urgency: 2,
            attributes: [
                'client_id'     => $orangeClient->id,
                'tech_id'       => $tech2->id,
                'category'      => 'Network',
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
            ],
            createdAt: now()->subDays(46)->subMinutes(135),
        );

        // --- 30d Window: 2 Resolved Tickets (14–20 days ago) ---
        // TCK-0003 (Arab Bank — P2 · 19/27, resolved by tech3)
        $this->seedScoredTicket(
            company: $arabBank,
            asset: $abExadata,
            impact: 2,
            urgency: 2,
            attributes: [
                'client_id'     => $arabBankClient->id,
                'tech_id'       => $tech3->id,
                'category'      => 'Hardware',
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
            ],
            createdAt: now()->subDays(20)->subMinutes(100),
        );

        // TCK-0004 (Zain Jordan — P2 · 19/27, resolved by tech3)
        $this->seedScoredTicket(
            company: $zain,
            asset: $znServer,
            impact: 2,
            urgency: 2,
            attributes: [
                'client_id'     => $zainClient->id,
                'tech_id'       => $tech3->id,
                'category'      => 'Hardware',
                'status'        => 'Resolved',
                'description'   => 'Subscriber provisioning host dropping SNMP health monitoring traps during high disk I/O bursts.',
                'root_cause'    => 'Outdated iDRAC9 lifecycle controller firmware causing SNMP agent stalls.',
                'actions_taken' => [
                    'Updated Firmware / Drivers',
                    'Ran Diagnostic Health Check',
                ],
                'worklog_notes' => 'Applied Dell iDRAC9 firmware bundle v7.00.30, validated RAID array write-back caching, and confirmed continuous SNMP telemetry to NOC.',
                'sla_breached'  => false,
                'assigned_at'   => now()->subDays(14)->subMinutes(95),
                'resolved_at'   => now()->subDays(14)->subMinutes(40),
            ],
            createdAt: now()->subDays(14)->subMinutes(105),
        );

        // --- 7d / Today Window: 3 Resolved Tickets (tech2 = 2 today, tech1 = 1 today, tech3 = 0 today) ---
        // TCK-0005 (Zain Jordan — P1 · 23/27, SLA Breached > 120m Gold SLA, resolved today by tech2)
        $tck5ResolvedAt = $todayTimestamp(55, 0.35);
        $this->seedScoredTicket(
            company: $zain,
            asset: $znErp,
            impact: 3,
            urgency: 3,
            attributes: [
                'client_id'     => $zainClient->id,
                'tech_id'       => $tech2->id,
                'category'      => 'Software',
                'status'        => 'Resolved',
                'description'   => 'Core Billing ERP batch rating service returning HTTP 503 timeouts during monthly subscriber invoice cycle.',
                'root_cause'    => 'Database connection pool exhaustion caused by unindexed billing reconciliation query.',
                'actions_taken' => [
                    'Restarted Hardware / Service',
                    'Cleared Cache / Reset Application',
                    'Ran Diagnostic Health Check',
                ],
                'worklog_notes' => 'Captured thread dump, recycled stalled ERP billing workers, enforced 30s pool timeout cap, and verified complete invoice queue drain.',
                'sla_breached'  => true, // 185m elapsed > 120m Gold SLA (+65m overdue)
                'assigned_at'   => $tck5ResolvedAt->copy()->subMinutes(150),
                'resolved_at'   => $tck5ResolvedAt,
            ],
            createdAt: $tck5ResolvedAt->copy()->subMinutes(185),
        );

        // TCK-0006 (Nova — P3 · 12/27, resolved today by tech2 -> tech2 has 2 resolved today)
        $tck6ResolvedAt = $todayTimestamp(32, 0.55);
        $this->seedScoredTicket(
            company: $nova,
            asset: $nvCrm,
            impact: 2,
            urgency: 1,
            attributes: [
                'client_id'     => $novaClient->id,
                'tech_id'       => $tech2->id,
                'category'      => 'Software',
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
                'assigned_at'   => $tck6ResolvedAt->copy()->subMinutes(45),
                'resolved_at'   => $tck6ResolvedAt,
            ],
            createdAt: $tck6ResolvedAt->copy()->subMinutes(60),
        );

        // TCK-0007 (Arab Bank — P1 · 24/27, resolved today by tech1 Zaid Al-Masri -> tech1 has 1 resolved today)
        $tck7ResolvedAt = $todayTimestamp(18, 0.75);
        $this->seedScoredTicket(
            company: $arabBank,
            asset: $abSwitch,
            impact: 3,
            urgency: 2,
            attributes: [
                'client_id'     => $arabBankClient->id,
                'tech_id'       => $tech1->id,
                'category'      => 'Network',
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
                'assigned_at'   => $tck7ResolvedAt->copy()->subMinutes(48),
                'resolved_at'   => $tck7ResolvedAt,
            ],
            createdAt: $tck7ResolvedAt->copy()->subMinutes(62),
        );

        // --- 2 Escalated Tickets (Rich Multi-Line Notes, Highlighted at Top of Admin Queue) ---
        // TCK-0008 (Arab Bank — P1 · 27/27, SLA Breached)
        $this->seedScoredTicket(
            company: $arabBank,
            asset: $abFirewall,
            impact: 3,
            urgency: 3,
            attributes: [
                'client_id'     => $arabBankClient->id,
                'tech_id'       => $tech1->id,
                'category'      => 'Network',
                'status'        => 'Escalated',
                'description'   => 'Active/passive HA perimeter firewall cluster entered split-brain condition following security profile push across main headquarters.',
                'worklog_notes' => "[ESCALATED BY Zaid Al-Masri]: HA1/HA2 dedicated fiber heartbeat link verified physically intact (-3.1 dBm).\nControl-plane failover daemon remains unresponsive after CLI management restart.\nRequires Tier 2 Palo Alto vendor intervention and maintenance window authorization before forcing passive node takeover.",
                'sla_breached'  => true, // 175m elapsed > 120m Gold SLA (+55m overdue)
                'assigned_at'   => now()->subMinutes(155),
            ],
            createdAt: now()->subMinutes(175),
        );

        // TCK-0009 (Orange Jordan — P2 · 18/27, Within Silver 240m SLA)
        $this->seedScoredTicket(
            company: $orange,
            asset: $orProliant,
            impact: 2,
            urgency: 2,
            attributes: [
                'client_id'     => $orangeClient->id,
                'tech_id'       => $tech2->id,
                'category'      => 'Hardware',
                'status'        => 'Escalated',
                'description'   => 'Virtualization compute host reporting degraded Smart Array RAID storage controller warning on NVMe drive bay 3.',
                'worklog_notes' => "[ESCALATED BY Mohammad Khoury]: Smart Array P408i-a controller firmware mismatch detected on drive bay 3.\nLive VMware vMotion evacuation blocked by pinned storage LUN.\nAwaiting Tier 2 Infrastructure Lead sign-off before online controller microcode flash.",
                'sla_breached'  => false,
                'assigned_at'   => now()->subMinutes(95),
            ],
            createdAt: now()->subMinutes(110),
        );

        // --- 4 Open Unassigned Tickets (1 per Company — Showcases Anti-Starvation SLA Aging) + 3 In Progress ---
        // TCK-0010 (Arab Bank — Open P2 · 19/27, 108m old on 120m Gold SLA -> +9 aging => Effective Score 28!)
        // Visibly boosted ABOVE fresh P1 TCK-0014 (Effective Score 24)!
        $this->seedScoredTicket(
            company: $arabBank,
            asset: $abExadata,
            impact: 2,
            urgency: 2,
            attributes: [
                'client_id'    => $arabBankClient->id,
                'tech_id'      => null,
                'category'     => 'Hardware',
                'status'       => 'Open',
                'description'  => 'Exadata storage cell flash-cache latency spiked above 18ms across core banking reporting nodes; slot 6 NVMe module flagging predictive wear threshold.',
                'sla_breached' => false,
            ],
            createdAt: now()->subMinutes(108),
        );

        // TCK-0011 (Nova — Open P3 · 14/27, 250m old on 480m Bronze SLA -> +5 aging => Effective Score 19)
        $this->seedScoredTicket(
            company: $nova,
            asset: $nvUps,
            impact: 2,
            urgency: 1,
            attributes: [
                'client_id'    => $novaClient->id,
                'tech_id'      => null,
                'category'     => 'Hardware',
                'status'       => 'Open',
                'description'  => 'Rack Smart-UPS switched briefly to battery bypass during utility sag; self-test now reporting reduced battery cartridge runtime.',
                'sla_breached' => false,
            ],
            createdAt: now()->subMinutes(250),
        );

        // TCK-0012 (Orange Jordan — Open P2 · 17/27, 125m old on 240m Silver SLA -> +5 aging => Effective Score 22)
        $this->seedScoredTicket(
            company: $orange,
            asset: $orRouter,
            impact: 2,
            urgency: 1,
            attributes: [
                'client_id'    => $orangeClient->id,
                'tech_id'      => null,
                'category'     => 'Network',
                'status'       => 'Open',
                'description'  => 'OSPF neighbor adjacency flapping intermittently on regional distribution interface xe-0/1/2 causing minor MPLS rerouting jitter.',
                'sla_breached' => false,
            ],
            createdAt: now()->subMinutes(125),
        );

        // TCK-0013 (Arab Bank — In Progress #1 on tech1 Zaid Al-Masri -> P1 · 27/27)
        $this->seedScoredTicket(
            company: $arabBank,
            asset: $abSwitch,
            impact: 3,
            urgency: 3,
            attributes: [
                'client_id'    => $arabBankClient->id,
                'tech_id'      => $tech1->id,
                'category'     => 'Network',
                'status'       => 'In Progress',
                'description'  => 'Primary core switch uplink trunk experiencing intermittent CRC errors and packet loss on ATM settlement VLAN 40. Live optical power verification and port diagnostics underway.',
                'sla_breached' => false,
                'assigned_at'  => now()->subMinutes(35),
            ],
            createdAt: now()->subMinutes(45),
        );

        // TCK-0014 (Zain Jordan — Fresh Open P1 · 24/27, 10m old on 120m Gold SLA -> +0 aging => Effective Score 24)
        $this->seedScoredTicket(
            company: $zain,
            asset: $znFirewall,
            impact: 2,
            urgency: 3,
            attributes: [
                'client_id'    => $zainClient->id,
                'tech_id'      => null,
                'category'     => 'Network',
                'status'       => 'Open',
                'description'  => 'Site-to-site IPsec VPN tunnel between Amman HQ and disaster recovery datacenter dropping Phase-2 SA negotiations under peak traffic.',
                'sla_breached' => false,
            ],
            createdAt: now()->subMinutes(10),
        );

        // TCK-0015 (Zain Jordan — In Progress #2 on tech2 Mohammad Khoury -> P1 · 22/27)
        $this->seedScoredTicket(
            company: $zain,
            asset: $znServer,
            impact: 2,
            urgency: 3,
            attributes: [
                'client_id'    => $zainClient->id,
                'tech_id'      => $tech2->id,
                'category'     => 'Hardware',
                'status'       => 'In Progress',
                'description'  => 'Primary subscriber provisioning cluster node exhibiting elevated ECC memory correctable error rate on DIMM slot A4 during live traffic.',
                'sla_breached' => false,
                'assigned_at'  => now()->subMinutes(22),
            ],
            createdAt: now()->subMinutes(30),
        );

        // TCK-0016 (Orange Jordan — In Progress #3 on tech3 Tariq Al-Omari -> P2 · 20/27)
        $this->seedScoredTicket(
            company: $orange,
            asset: $orUmbrella,
            impact: 2,
            urgency: 2,
            attributes: [
                'client_id'    => $orangeClient->id,
                'tech_id'      => $tech3->id,
                'category'     => 'Network',
                'status'       => 'In Progress',
                'description'  => 'Regional DNS security enforcement forwarder experiencing intermittent EDNS0 client-subnet tag drops on enterprise Wi-Fi egress.',
                'sla_breached' => false,
                'assigned_at'  => now()->subMinutes(18),
            ],
            createdAt: now()->subMinutes(25),
        );
    }

    /**
     * Compute authentic weighted score via PriorityScoringService and persist with historical timestamps.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function seedScoredTicket(
        Company $company,
        Asset $asset,
        int $impact,
        int $urgency,
        array $attributes,
        Carbon $createdAt,
    ): Ticket {
        $scoring = $this->scoringService->calculate(
            impact: $impact,
            urgency: $urgency,
            asset: $asset,
            company: $company,
        );

        $ticket = new Ticket(array_merge($attributes, [
            'company_id'     => $company->id,
            'asset_id'       => $asset->id,
            'impact'         => $scoring['impact'],
            'urgency'        => $scoring['urgency'],
            'priority_score' => $scoring['priority_score'],
            'priority'       => $scoring['priority'],
        ]));

        $ticket->created_at = $createdAt;
        $ticket->updated_at = $attributes['resolved_at'] ?? $attributes['assigned_at'] ?? $createdAt;
        $ticket->save();

        return $ticket;
    }
}
