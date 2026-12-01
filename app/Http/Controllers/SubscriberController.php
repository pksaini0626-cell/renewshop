<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'required_without:email'],
        ]);

        Subscriber::create([
            'email' => ! empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'whatsapp' => ! empty($data['whatsapp']) ? trim($data['whatsapp']) : null,
            'source' => 'homepage',
            'is_active' => true,
        ]);

        return back()->with('subscriber_success', 'Subscribed! We will alert you when new stock & deals arrive.');
    }
}
