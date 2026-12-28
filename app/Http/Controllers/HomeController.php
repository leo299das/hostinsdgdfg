<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Plan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->get();
        $featuredPlans = Plan::with('category')->where('is_active', true)->where('requires_quote', false)->where('is_featured', true)->take(3)->get();
        if ($featuredPlans->count() < 3) {
            $featuredPlans = Plan::with('category')->where('is_active', true)->where('requires_quote', false)->orderBy('price_monthly')->take(3)->get();
        }
        return view('pages.home', compact('categories', 'featuredPlans'));
    }

    public function minecraft()
    {
        $budget = Category::with(['plans' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])->where('slug', 'minecraft-budget')->first();
        $amd = Category::with(['plans' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])->where('slug', 'minecraft-amd-performance')->first();
        return view('pages.minecraft', compact('budget', 'amd'));
    }

    public function vps()
    {
        $vps = Category::with(['plans' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])->where('slug', 'kvm-cloud-vps')->first();
        return view('pages.vps', compact('vps'));
    }

    public function infrastructure() { return view('pages.infrastructure'); }
    public function about() { return view('pages.about'); }
    public function refund() { return view('pages.refund'); }
    public function support() { return view('pages.support'); }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:3000',
        ]);
        ContactMessage::create($data);
        return back()->with('success', 'Thank you! Your message has been received by our team.');
    }
}
