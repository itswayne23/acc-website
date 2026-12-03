<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminInquiryController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return response()->json([
                'message' => 'Invalid email or password.',
            ], 422);
        }

        $request->session()->regenerate();

        return response()->json([
            'user' => Auth::user()?->only(['id', 'name', 'email']),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()?->only(['id', 'name', 'email']),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');

        $inquiries = Inquiry::query()
            ->with('plan:id,name,price,billing_cycle,speed_label')
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return response()->json(['inquiries' => $inquiries]);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,contacted,scheduled'],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Inquiry status updated.',
            'inquiry' => $inquiry->load('plan:id,name,price,billing_cycle,speed_label'),
        ]);
    }
}
