<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Plan;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class XyleeController extends Controller
{
    public function chat(Request $request)
    {
        $data = $request->validate(['message' => 'required|string|max:800']);
        $msg = mb_strtolower(trim($data['message']));
        $user = Auth::user();

        // Creator Engagement / Coming Soon / Launch
        if (str_contains($msg, 'creator') || str_contains($msg, 'partner') || str_contains($msg, 'sponsor') || str_contains($msg, 'youtube') || str_contains($msg, 'twitch') || str_contains($msg, 'coming soon') || str_contains($msg, 'launch') || str_contains($msg, 'waitlist') || str_contains($msg, 'start')) {
            $comingSoon = Setting::getValue('coming_soon_mode', '1') === '1';
            return response()->json([
                'reply' => ($comingSoon ? "**Mine X Hosting is launching soon!** Ordering is currently in **Coming Soon** pre-launch mode.\n\n" : '') . "Our **Creator Engagement Program** is open right now! YouTubers, streamers, Discord owners, and developers can apply for **early-access test servers**, **custom promo codes**, and **launch-day sponsorships** — and players can join our **Waitlist** to be notified first.",
                'links' => [
                    ['label' => 'Creator Engagement', 'url' => route('creators')],
                    ['label' => 'Join Waitlist', 'url' => route('creators') . '#waitlist'],
                ],
            ]);
        }

        if (str_contains($msg, 'my service') || str_contains($msg, 'my server') || str_contains($msg, 'my invoice') || str_contains($msg, 'my ticket') || str_contains($msg, 'account')) {
            if (!$user) {
                return response()->json([
                    'reply' => "I'm **Xylee**, your Mine X Hosting assistant. Please **Log In** or **Create an Account** so I can check your active services, invoices, wallet balance, and support tickets.",
                    'links' => [['label' => 'Sign In', 'url' => route('login')], ['label' => 'Register', 'url' => route('register')]],
                ]);
            }

            $active = $user->services()->where('status', 'active')->count();
            $pending = $user->services()->where('status', 'pending')->count();
            $unpaid = $user->invoices()->whereIn('status', ['unpaid', 'verification'])->count();
            $tickets = $user->tickets()->where('status', '!=', 'closed')->count();
            $bal = number_format((float) $user->wallet_balance, 2);

            return response()->json([
                'reply' => "Here is your live account summary, **{$user->name}**:\n• Active Servers: **{$active}** (Pending setup: **{$pending}**)\n• Unpaid / Verifying Invoices: **{$unpaid}**\n• Open Support Tickets: **{$tickets}**\n• Wallet Balance: **₹{$bal}**",
                'links' => [
                    ['label' => 'My Services', 'url' => route('dashboard.services')],
                    ['label' => 'Invoices', 'url' => route('dashboard.invoices')],
                    ['label' => 'Tickets', 'url' => route('tickets.index')],
                ],
            ]);
        }

        if (preg_match('/(\d+)\s*(player|ppl|user|member)/i', $msg, $m)) {
            $players = (int) $m[1];
            $modded = str_contains($msg, 'mod') || str_contains($msg, 'forge') || str_contains($msg, 'fabric');
            $need = max(2, (int) ceil($players * ($modded ? 0.55 : 0.3) + ($modded ? 4 : 1)));
            $catSlug = $modded ? 'minecraft-amd-performance' : 'minecraft-budget';
            $plan = Plan::whereHas('category', fn ($q) => $q->where('slug', $catSlug))
                ->where('requires_quote', false)
                ->where('ram_gb', '>=', $need)
                ->orderBy('ram_gb')
                ->first() ?? Plan::where('requires_quote', false)->orderByDesc('ram_gb')->first();

            if ($plan) {
                $note = $modded ? 'modded AMD Performance' : 'Minecraft Budget';
                return response()->json([
                    'reply' => "For **{$players} players**" . ($modded ? ' with **modpacks**' : '') . ", I recommend around **{$need} GB RAM**.\nBest match ({$note}): **{$plan->name}** — **{$plan->ram_gb} GB RAM**, {$plan->cpu}, {$plan->storage_gb} GB {$plan->storage_type} at **₹" . number_format((float) $plan->price_monthly, 0) . "/mo**.",
                    'links' => [['label' => 'Configure ' . $plan->name, 'url' => route('store.configure', $plan->slug)]],
                ]);
            }
        }

        if (str_contains($msg, 'fampay') || str_contains($msg, 'famx') || str_contains($msg, 'upi') || str_contains($msg, 'pay') || str_contains($msg, 'wallet')) {
            $upi = Setting::getValue('fampay_upi_id', 'minexhosting@fam');
            return response()->json([
                'reply' => "You can pay cleanly via **FamPay (FamX) UPI** or your **Mine X Wallet**:\n1. Add a plan to Cart and place your order.\n2. On the Invoice page, scan the live **UPI QR code** or tap **Open FamPay / UPI** (UPI ID: `{$upi}`).\n3. Submit your **12-digit UTR / Reference ID** and optional payment screenshot.\n4. Our finance team verifies and activates your server manually in Pterodactyl!",
                'links' => [
                    ['label' => 'View Cart', 'url' => route('cart.index')],
                    ['label' => 'My Wallet', 'url' => route('dashboard.wallet')],
                ],
            ]);
        }

        if (str_contains($msg, 'coupon') || str_contains($msg, 'promo') || str_contains($msg, 'discount') || str_contains($msg, 'offer') || str_contains($msg, 'code')) {
            $coupons = Coupon::where('is_active', true)->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))->get();
            if ($coupons->isEmpty()) {
                return response()->json(['reply' => 'There are no active public promo codes right now. Check back soon or ask Sales in a support ticket!']);
            }
            $list = $coupons->map(function ($c) {
                $val = rtrim(rtrim(number_format((float) $c->value, 2, '.', ''), '0'), '.');
                return "• **{$c->code}** — " . ($c->type === 'percent' ? "{$val}% off" : "₹{$val} off") . ($c->min_order > 0 ? " (min ₹" . number_format((float) $c->min_order, 0) . ")" : '');
            })->implode("\n");
            return response()->json([
                'reply' => "Active promo codes right now:\n{$list}\n\nApply them directly inside your Order Cart before checkout.",
                'links' => [['label' => 'Open Cart', 'url' => route('cart.index')]],
            ]);
        }

        if (str_contains($msg, 'vps') || str_contains($msg, 'kvm') || str_contains($msg, 'root') || str_contains($msg, 'bot')) {
            $vpsPlans = Plan::whereHas('category', fn ($q) => $q->where('slug', 'kvm-cloud-vps'))
                ->where('requires_quote', false)->orderBy('price_monthly')->get();
            $lines = $vpsPlans->map(fn ($p) => "• **{$p->name}** — {$p->cpu}, {$p->ram_gb} GB RAM, {$p->storage_gb} GB {$p->storage_type} (**₹" . number_format((float) $p->price_monthly, 0) . "/mo**)")->implode("\n");
            return response()->json([
                'reply' => "Our **KVM Cloud VPS** lineup includes full root SSH & DDoS shielding:\n{$lines}",
                'links' => [['label' => 'Browse KVM VPS', 'url' => route('vps')]],
            ]);
        }

        if (str_contains($msg, 'minecraft') || str_contains($msg, 'price') || str_contains($msg, 'plan') || str_contains($msg, 'cheap') || str_contains($msg, 'amd') || str_contains($msg, 'budget')) {
            $budget = Plan::whereHas('category', fn ($q) => $q->where('slug', 'minecraft-budget'))
                ->where('requires_quote', false)->orderBy('price_monthly')->take(5)->get();
            $lines = $budget->map(fn ($p) => "• **{$p->name}** ({$p->ram_gb} GB RAM) — **₹" . number_format((float) $p->price_monthly, 0) . "/mo**")->implode("\n");
            return response()->json([
                'reply' => "Here are our popular **Minecraft Budget** plans (AMD Performance also starts at **₹50/mo**):\n{$lines}\n\nTell me your player count (e.g., *\"25 players with mods\"*) and I'll size the exact plan for you!",
                'links' => [['label' => 'View All Minecraft Plans', 'url' => route('minecraft')]],
            ]);
        }

        if (str_contains($msg, 'panel') || str_contains($msg, 'pterodactyl') || str_contains($msg, 'ip') || str_contains($msg, 'login')) {
            return response()->json([
                'reply' => "After your invoice is approved, our administrators **manually create your server in Pterodactyl** and post your **Panel URL, Username, Server IP & Port** directly inside **Dashboard → My Services**.",
                'links' => [['label' => 'My Services', 'url' => route('dashboard.services')]],
            ]);
        }

        if (str_contains($msg, 'refund') || str_contains($msg, 'cancel') || str_contains($msg, 'chargeback')) {
            return response()->json([
                'reply' => "Refunds at **Mine X Hosting** are acceptable within **7 hours** of the original purchase — **only** if the issue is confirmed to be entirely on our side (service not delivered, unrecoverable hardware failure, or inability to provide the purchased service).\n\nNot refundable: user mistakes/misconfiguration, upgrades/downgrades/change of mind, user cancellations, third-party software/plugins, promotional/discounted/giveaway plans, or temporary issues resolved within a reasonable timeframe. Unauthorized chargebacks result in immediate suspension of all services.",
                'links' => [
                    ['label' => 'Terms & Refund Policy', 'url' => route('refund')],
                    ['label' => 'Open Refund Ticket', 'url' => route('tickets.create', ['department' => 'Refund', 'subject' => 'Refund Request'])],
                ],
            ]);
        }

        if (str_contains($msg, 'term') || str_contains($msg, 'tos') || str_contains($msg, 'rule') || str_contains($msg, 'policy')) {
            return response()->json([
                'reply' => "Key **Mine X Hosting Terms of Service** highlights:\n• No illegal content, DDoS, phishing, malware, crypto mining, spam, or resource abuse.\n• No account sharing, reselling, or unauthorized transfers.\n• Customers manage their own backups unless a paid backup add-on is included.\n• Official support is via Discord & Portal tickets (zero abuse tolerance).\n• Refund requests must be submitted within **7 hours** for confirmed provider-side failures.",
                'links' => [['label' => 'Read Full TOS & Policy', 'url' => route('refund')]],
            ]);
        }

        if (str_contains($msg, 'ticket') || str_contains($msg, 'support') || str_contains($msg, 'help') || str_contains($msg, 'human')) {
            return response()->json([
                'reply' => "Need a human engineer? Open a tracked support ticket inside your Client Portal (with file/screenshot attachment support) or join our Discord community.",
                'links' => [
                    ['label' => 'Create Ticket', 'url' => route('tickets.create')],
                    ['label' => 'Support Center', 'url' => route('support')],
                ],
            ]);
        }

        return response()->json([
            'reply' => "Hey! I'm **Xylee**, your Mine X Hosting AI assistant. Ask me anything like:\n• *\"Recommend a plan for 30 players with mods\"*\n• *\"How do I pay with FamPay?\"*\n• *\"Active promo codes?\"*\n• *\"What is the 7-hour refund policy?\"*\n• *\"Check my services\"*",
            'links' => [
                ['label' => 'Minecraft Plans', 'url' => route('minecraft')],
                ['label' => 'KVM VPS', 'url' => route('vps')],
            ],
        ]);
    }
}
