<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\CreatorApplication;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\User;
use App\Models\WaitlistSubscriber;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. RBAC Staff & Client Accounts
        $admin = User::create([
            'name' => 'Mine X Super Admin',
            'email' => 'admin@minexhosting.com',
            'password' => Hash::make('Admin@12345'),
            'role' => 'super_admin',
            'is_admin' => true,
            'wallet_balance' => 0,
        ]);
        User::create([
            'name' => 'Mine X Finance',
            'email' => 'finance@minexhosting.com',
            'password' => Hash::make('Finance@12345'),
            'role' => 'finance',
            'is_admin' => false,
            'wallet_balance' => 0,
        ]);
        User::create([
            'name' => 'Mine X Support',
            'email' => 'support@minexhosting.com',
            'password' => Hash::make('Support@12345'),
            'role' => 'support',
            'is_admin' => false,
            'wallet_balance' => 0,
        ]);
        $client = User::create([
            'name' => 'Demo Client',
            'email' => 'client@minexhosting.com',
            'password' => Hash::make('Client@12345'),
            'role' => 'client',
            'is_admin' => false,
            'wallet_balance' => 500.00,
        ]);

        // 2. Categories
        $budget = Category::create([
            'name' => 'Minecraft Budget',
            'slug' => 'minecraft-budget',
            'type' => 'minecraft',
            'description' => 'Cost-effective hosting for survival SMPs, friends, and growing Minecraft communities.',
            'image' => 'images/server-hall.jpg',
            'sort_order' => 1,
        ]);
        $amd = Category::create([
            'name' => 'AMD Performance',
            'slug' => 'minecraft-amd-performance',
            'type' => 'minecraft',
            'description' => 'High-clock AMD processors built for heavy modpacks, Factions, and high-player networks.',
            'image' => 'images/cpu-processor.jpg',
            'sort_order' => 2,
        ]);
        $vps = Category::create([
            'name' => 'KVM Cloud VPS',
            'slug' => 'kvm-cloud-vps',
            'type' => 'vps',
            'description' => 'Full root SSH access, dedicated vCPU cores, Gen4 NVMe arrays, and DDoS mitigation.',
            'image' => 'images/server-racks-dark.jpg',
            'sort_order' => 3,
        ]);

        // 3. Plans (18 total)
        $budgetPlans = [
            ['name' => 'Dirt', 'slug' => 'budget-dirt', 'cpu' => '100% CPU', 'ram_gb' => 2, 'storage_gb' => 10, 'price_monthly' => 25, 'description' => 'Starter plan for small private worlds', 'image' => 'images/server-hall.jpg'],
            ['name' => 'Stone', 'slug' => 'budget-stone', 'cpu' => '200% CPU', 'ram_gb' => 4, 'storage_gb' => 20, 'price_monthly' => 59, 'description' => 'Smooth SMP for growing friends', 'image' => 'images/it-server-closeup.jpg'],
            ['name' => 'Iron', 'slug' => 'budget-iron', 'cpu' => '300% CPU', 'ram_gb' => 8, 'storage_gb' => 30, 'price_monthly' => 129, 'description' => 'Solid mid-range survival pick', 'image' => 'images/hardware-macro.jpg'],
            ['name' => 'Redstone', 'slug' => 'budget-redstone', 'cpu' => '400% CPU', 'ram_gb' => 16, 'storage_gb' => 40, 'price_monthly' => 249, 'description' => 'Power tier for heavy plugins', 'image' => 'images/motherboard-red.jpg'],
            ['name' => 'Gold', 'slug' => 'budget-gold', 'badge' => 'POPULAR', 'cpu' => '500% CPU', 'ram_gb' => 32, 'storage_gb' => 50, 'price_monthly' => 399, 'is_featured' => true, 'description' => 'Best value for Minecraft networks', 'image' => 'images/datacenter-corridor.jpg'],
            ['name' => 'Emerald', 'slug' => 'budget-emerald', 'cpu' => '600% CPU', 'ram_gb' => 48, 'storage_gb' => 60, 'price_monthly' => 549, 'description' => 'Built for large public networks', 'image' => 'images/server-racks-dark.jpg'],
            ['name' => 'Custom Node', 'slug' => 'budget-custom', 'badge' => 'QUOTE', 'cpu' => 'Custom CPU', 'ram_gb' => 64, 'storage_gb' => 100, 'price_monthly' => 0, 'requires_quote' => true, 'description' => 'Tailored via support ticket', 'image' => 'images/it-datacenter-wide.jpg'],
        ];
        foreach ($budgetPlans as $i => $p) {
            Plan::create(array_merge([
                'category_id' => $budget->id,
                'storage_type' => 'SSD',
                'features' => ['DDoS Protection', 'Manual Pterodactyl Setup', 'Ticket Support'],
                'sort_order' => $i + 1,
            ], $p));
        }

        $amdPlans = [
            ['name' => 'Dirt AMD', 'slug' => 'amd-dirt', 'cpu' => '100% AMD CPU', 'ram_gb' => 2, 'storage_gb' => 10, 'price_monthly' => 50, 'description' => 'Entry high-clock AMD node', 'image' => 'images/cpu-processor.jpg'],
            ['name' => 'Stone AMD', 'slug' => 'amd-stone', 'cpu' => '200% AMD CPU', 'ram_gb' => 4, 'storage_gb' => 20, 'price_monthly' => 99, 'description' => 'Crisp TPS for modern 1.21+', 'image' => 'images/gpu-hardware.jpg'],
            ['name' => 'Iron AMD', 'slug' => 'amd-iron', 'cpu' => '300% AMD CPU', 'ram_gb' => 8, 'storage_gb' => 30, 'price_monthly' => 199, 'description' => 'Serious modded performance', 'image' => 'images/hardware-macro.jpg'],
            ['name' => 'Redstone AMD', 'slug' => 'amd-redstone', 'cpu' => '400% AMD CPU', 'ram_gb' => 16, 'storage_gb' => 40, 'price_monthly' => 349, 'description' => 'Built for Forge & NeoForge', 'image' => 'images/motherboard-red.jpg'],
            ['name' => 'Gold AMD', 'slug' => 'amd-gold', 'badge' => 'BEST TPS', 'cpu' => '600% AMD CPU', 'ram_gb' => 32, 'storage_gb' => 50, 'price_monthly' => 599, 'is_featured' => true, 'description' => 'Flagship AMD performance pick', 'image' => 'images/cpu-processor.jpg'],
            ['name' => 'Emerald AMD', 'slug' => 'amd-emerald', 'cpu' => '800% AMD CPU', 'ram_gb' => 48, 'storage_gb' => 60, 'price_monthly' => 899, 'description' => 'High-traffic event networks', 'image' => 'images/datacenter-corridor.jpg'],
            ['name' => 'Custom AMD', 'slug' => 'amd-custom', 'badge' => 'QUOTE', 'cpu' => 'Dedicated AMD', 'ram_gb' => 64, 'storage_gb' => 120, 'price_monthly' => 0, 'requires_quote' => true, 'description' => 'Dedicated resources via ticket', 'image' => 'images/it-datacenter-wide.jpg'],
        ];
        foreach ($amdPlans as $i => $p) {
            Plan::create(array_merge([
                'category_id' => $amd->id,
                'storage_type' => 'NVMe SSD',
                'features' => ['High-Clock AMD Cores', 'DDoS Mitigation', 'Manual Pterodactyl Setup'],
                'sort_order' => $i + 1,
            ], $p));
        }

        $vpsPlans = [
            ['name' => 'Starter VPS', 'slug' => 'vps-starter', 'cpu' => '2 vCPU', 'ram_gb' => 4, 'storage_gb' => 40, 'price_monthly' => 199, 'description' => 'Ideal for Discord bots & apps', 'image' => 'images/dev-terminal.jpg'],
            ['name' => 'Performance VPS', 'slug' => 'vps-performance', 'badge' => 'POPULAR', 'cpu' => '4 vCPU', 'ram_gb' => 8, 'storage_gb' => 80, 'price_monthly' => 399, 'is_featured' => true, 'description' => 'Balanced compute & NVMe speed', 'image' => 'images/server-racks-dark.jpg'],
            ['name' => 'Ultra VPS', 'slug' => 'vps-ultra', 'cpu' => '8 vCPU', 'ram_gb' => 16, 'storage_gb' => 160, 'price_monthly' => 799, 'description' => 'Heavy workloads & proxies', 'image' => 'images/cyber-security.jpg'],
            ['name' => 'Custom Node VPS', 'slug' => 'vps-custom', 'badge' => 'QUOTE', 'cpu' => 'Custom vCPU', 'ram_gb' => 32, 'storage_gb' => 320, 'price_monthly' => 0, 'requires_quote' => true, 'description' => 'Custom specs via ticket', 'image' => 'images/it-datacenter-wide.jpg'],
        ];
        foreach ($vpsPlans as $i => $p) {
            Plan::create(array_merge([
                'category_id' => $vps->id,
                'storage_type' => 'Gen4 NVMe',
                'features' => ['Full Root SSH', 'Dedicated IPv4/Port', 'DDoS Protection'],
                'sort_order' => $i + 1,
            ], $p));
        }

        // 4. Default FamPay, Coming Soon & Announcement Settings
        Setting::setValue('coming_soon_mode', '1');
        Setting::setValue('fampay_upi_id', 'minexhosting@fam');
        Setting::setValue('fampay_payee_name', 'Mine X Hosting');
        Setting::setValue('fampay_note', 'Pay using FamPay (FamX) or any UPI app, then enter your 12-digit UTR/Reference ID below.');
        Setting::setValue('announcement_active', '1');
        Setting::setValue('announcement_text', 'COMING SOON — Mine X Hosting is launching shortly! Apply for Creator Engagement & Early Access.');
        Setting::setValue('discord_webhook_url', '');

        // 5. Promo Coupon
        Coupon::create([
            'code' => 'MINEX10',
            'type' => 'percent',
            'value' => 10,
            'min_order' => 50,
            'is_active' => true,
        ]);

        // 6. Kharchify Budgets & Sample Expenses (for rich Chart.js dashboards)
        $month = now()->format('Y-m');
        $budgetSeeds = [
            'Dedicated Nodes' => 25000,
            'Network & DDoS' => 5000,
            'Domains & SSL' => 2000,
            'Marketing & Ads' => 4000,
            'Staff & Payouts' => 10000,
            'Software & Tools' => 3000,
            'Refunds' => 2500,
            'Misc Operations' => 2000,
        ];
        foreach ($budgetSeeds as $cat => $limit) {
            Budget::create(['category' => $cat, 'month' => $month, 'limit_amount' => $limit]);
        }

        $expenseSeeds = [
            ['title' => 'Mumbai AMD Baremetal Node', 'category' => 'Dedicated Nodes', 'amount' => 11500, 'daysAgo' => 4, 'vendor' => 'DataCenter India'],
            ['title' => 'Singapore Node Renewal', 'category' => 'Dedicated Nodes', 'amount' => 8200, 'daysAgo' => 32, 'vendor' => 'SG Host'],
            ['title' => 'Layer 4/7 DDoS Mitigation', 'category' => 'Network & DDoS', 'amount' => 2800, 'daysAgo' => 8, 'vendor' => 'EdgeShield'],
            ['title' => 'Domain & DNS Renewal', 'category' => 'Domains & SSL', 'amount' => 950, 'daysAgo' => 60, 'vendor' => 'Cloudflare'],
            ['title' => 'YouTube Creator Promo', 'category' => 'Marketing & Ads', 'amount' => 1800, 'daysAgo' => 12, 'vendor' => 'Creator Partner'],
            ['title' => 'Monitoring & Backups Tool', 'category' => 'Software & Tools', 'amount' => 1200, 'daysAgo' => 18, 'vendor' => 'OpsSuite'],
        ];
        foreach ($expenseSeeds as $e) {
            Expense::create([
                'user_id' => $admin->id,
                'title' => $e['title'],
                'category' => $e['category'],
                'amount' => $e['amount'],
                'expense_date' => now()->subDays($e['daysAgo'])->toDateString(),
                'vendor' => $e['vendor'],
                'payment_method' => 'UPI / Bank',
            ]);
        }

        // 7. Sample Client Order, Active Service, Paid Invoice & Ticket (gives live charts immediate data)
        $goldPlan = Plan::where('slug', 'budget-gold')->first();
        $vpsPlan = Plan::where('slug', 'vps-performance')->first();

        $ord1 = Order::create([
            'order_number' => 'MX-ORD-1001',
            'user_id' => $client->id,
            'subtotal' => 399,
            'discount' => 0,
            'total' => 399,
            'status' => 'active',
            'payment_method' => 'FamPay (UPI)',
        ]);
        Service::create([
            'user_id' => $client->id,
            'order_id' => $ord1->id,
            'plan_id' => $goldPlan->id,
            'name' => 'play.demosmp.in',
            'billing_cycle' => 'monthly',
            'location' => 'Mumbai, India',
            'software_os' => 'Paper 1.21.x',
            'price_recurring' => 399,
            'status' => 'active',
            'panel_url' => 'https://panel.minexhosting.com',
            'panel_username' => 'demo_client',
            'server_ip' => '103.180.0.10',
            'server_port' => '25565',
            'next_due_at' => now()->addMonth(),
        ]);
        Invoice::create([
            'invoice_number' => 'MX-INV-1001',
            'user_id' => $client->id,
            'order_id' => $ord1->id,
            'invoice_type' => 'order',
            'amount' => 399,
            'status' => 'paid',
            'payment_method' => 'FamPay (UPI)',
            'payment_reference' => '436012345678',
            'due_date' => now()->toDateString(),
            'paid_at' => now()->subDays(2),
        ]);

        $ord2 = Order::create([
            'order_number' => 'MX-ORD-1002',
            'user_id' => $client->id,
            'subtotal' => 399,
            'discount' => 0,
            'total' => 399,
            'status' => 'pending',
            'payment_method' => 'FamPay (UPI)',
        ]);
        Service::create([
            'user_id' => $client->id,
            'order_id' => $ord2->id,
            'plan_id' => $vpsPlan->id,
            'name' => 'bot-node-1',
            'billing_cycle' => 'monthly',
            'location' => 'Singapore, SEA',
            'software_os' => 'Ubuntu 24.04 LTS',
            'price_recurring' => 399,
            'status' => 'pending',
        ]);
        Invoice::create([
            'invoice_number' => 'MX-INV-1002',
            'user_id' => $client->id,
            'order_id' => $ord2->id,
            'invoice_type' => 'order',
            'amount' => 399,
            'status' => 'verification',
            'payment_method' => 'FamPay (UPI)',
            'payment_reference' => '436098765432',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);

        $ticket = Ticket::create([
            'ticket_number' => 'MX-TKT-1001',
            'user_id' => $client->id,
            'subject' => 'Welcome to Mine X Hosting Support',
            'department' => 'Technical',
            'priority' => 'low',
            'status' => 'answered',
            'last_reply_at' => now(),
        ]);
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'is_staff' => true,
            'message' => 'Hey! Thanks for choosing Mine X Hosting. Let us know anytime you need help with plugins, Pterodactyl access, or billing.',
        ]);

        // 8. Sample Creator Engagement & Waitlist Entries
        CreatorApplication::create([
            'name' => 'Demo Creator',
            'email' => 'creator@example.com',
            'discord_tag' => 'democreator',
            'platform' => 'YouTube',
            'channel_url' => 'https://youtube.com/@minexcreator',
            'followers_count' => 12500,
            'avg_views' => 3200,
            'content_type' => 'Minecraft SMP & PvP',
            'pitch' => 'Launching a 100-player survival series on Mine X Hosting launch day.',
            'status' => 'pending',
        ]);
        WaitlistSubscriber::create([
            'email' => 'earlyaccess@example.com',
            'discord_tag' => 'earlygamer',
            'interest' => 'Minecraft AMD Performance',
        ]);
    }
}
