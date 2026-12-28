<?php

namespace App\Http\Controllers;

use App\Models\CreatorApplication;
use App\Models\WaitlistSubscriber;
use App\Services\Audit;
use App\Services\DiscordWebhook;
use Illuminate\Http\Request;

class CreatorController extends Controller
{
    public function index()
    {
        $waitlistCount = WaitlistSubscriber::count();
        $creatorCount = CreatorApplication::count();
        return view('pages.creators', compact('waitlistCount', 'creatorCount'));
    }

    public function apply(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'discord_tag' => 'nullable|string|max:80',
            'platform' => 'required|in:YouTube,Twitch,Instagram,Kick,Discord,Other',
            'channel_url' => 'required|url|max:300',
            'followers_count' => 'required|integer|min:0|max:100000000',
            'avg_views' => 'nullable|integer|min:0|max:100000000',
            'content_type' => 'nullable|string|max:100',
            'pitch' => 'nullable|string|max:1500',
        ]);
        $data['avg_views'] = $data['avg_views'] ?? 0;
        $data['status'] = 'pending';

        $app = CreatorApplication::create($data);
        Audit::log('creator.applied', $app->email, "{$app->platform} ({$app->followers_count})");
        DiscordWebhook::send('New Creator Application', "Creator: **{$app->name}** ({$app->platform})\nFollowers: **{$app->followers_count}**\nChannel: {$app->channel_url}");

        return back()->with('success', 'Creator Engagement application submitted! Our partnerships team will contact you before launch.');
    }

    public function joinWaitlist(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:150',
            'discord_tag' => 'nullable|string|max:80',
            'interest' => 'nullable|string|max:80',
        ]);

        WaitlistSubscriber::updateOrCreate(
            ['email' => strtolower(trim($data['email']))],
            [
                'discord_tag' => $data['discord_tag'] ?? null,
                'interest' => $data['interest'] ?? 'Minecraft & VPS',
            ]
        );

        DiscordWebhook::send('New Waitlist Signup', "Email: **{$data['email']}**\nInterest: " . ($data['interest'] ?? 'Minecraft & VPS'));
        return back()->with('success', 'You are on the Mine X Hosting launch waitlist! We will notify you first when orders open.');
    }

    public function adminIndex()
    {
        $applications = CreatorApplication::latest()->get();
        $waitlist = WaitlistSubscriber::latest()->get();
        return view('admin.creators', compact('applications', 'waitlist'));
    }

    public function updateStatus(Request $request, CreatorApplication $application)
    {
        $data = $request->validate(['status' => 'required|in:pending,approved,declined']);
        $application->update(['status' => $data['status']]);
        Audit::log('creator.status_updated', $application->email, "Status: {$data['status']}");
        return back()->with('success', "Creator application for {$application->name} marked {$data['status']}.");
    }
}
