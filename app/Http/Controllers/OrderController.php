<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Models\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $this->rejectUnexpectedFields($request, [
            'theme_id', 'package_id', 'customer_name', 'whatsapp', 'email', 'couple_names',
            'event_date', 'order_type', 'referral_code', 'notes', 'website',
        ]);
        $validated = $request->validate([
            'theme_id' => ['nullable', 'integer', 'exists:themes,id'],
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'couple_names' => ['required', 'string', 'max:120'],
            'event_date' => ['nullable', 'date'],
            'order_type' => ['required', 'in:template,custom'],
            'referral_code' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'theme_id.*' => 'Silakan pilih tema yang tersedia.',
            'package_id.*' => 'Silakan pilih paket yang tersedia.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'couple_names.required' => 'Nama pasangan mempelai wajib diisi.',
        ]);

        // Simple honeypot bot check
        if (filled($request->input('website'))) {
            return back();
        }

        $orderCode = 'INV-'.now()->format('Y').'-'.strtoupper(Str::random(4));
        while (Order::where('order_code', $orderCode)->exists()) {
            $orderCode = 'INV-'.now()->format('Y').'-'.strtoupper(Str::random(4));
        }

        $theme = ! empty($validated['theme_id']) ? Theme::with(['category', 'package'])->findOrFail($validated['theme_id']) : null;
        $package = Package::whereIn('slug', array_keys(Package::tiers()))
            ->when(isset($validated['package_id']),
                fn ($query) => $query->whereKey($validated['package_id']),
                fn ($query) => $query->where('slug', $theme?->minimumTier() ?? 'premium'))
            ->first();

        if (! $package || ($theme && (! $theme->is_active || ! $theme->allowsTier($package->slug)))) {
            throw ValidationException::withMessages(['package_id' => 'Paket tidak sesuai dengan tema. Silakan pilih paket yang tersedia.']);
        }

        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $request->user()?->id,
            'theme_id' => $theme?->id,
            'package_id' => $package->id,
            'customer_name' => $validated['customer_name'],
            'whatsapp' => $validated['whatsapp'],
            'email' => $validated['email'] ?? null,
            'couple_names' => $validated['couple_names'],
            'event_date' => $validated['event_date'] ?? null,
            'order_type' => $validated['order_type'],
            'referral_code' => ! empty($validated['referral_code']) ? strtoupper(trim($validated['referral_code'])) : null,
            'total_amount' => $package->price,
            'payment_status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        $order->load(['theme', 'package']);

        return back()->with('order_success', [
            'code' => $order->order_code,
            'customer_name' => $order->customer_name,
            'couple_names' => $order->couple_names,
            'theme_name' => $theme?->name ?? 'Desain Custom Eksklusif',
            'package_name' => $package->name,
            'total' => $order->formatted_total,
            'wa_url' => $order->whatsappConfirmUrl(),
        ]);
    }
}
