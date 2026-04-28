<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        $emails = DB::table('alert_emails')
            ->orderBy('id', 'DESC')
            ->get();

        return view('settings.index', compact('emails'));
    }

    public function storeEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:alert_emails,email',
        ]);

        DB::table('alert_emails')->insert([
            'email' => strtolower($request->email),
            'is_active' => 1,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Alert email added successfully');
    }

    public function toggleEmail($id)
    {
        $email = DB::table('alert_emails')->where('id', $id)->first();

        if (!$email) {
            return back()->with('error', 'Email not found');
        }

        DB::table('alert_emails')
            ->where('id', $id)
            ->update([
                'is_active' => $email->is_active ? 0 : 1
            ]);

        return back()->with('success', 'Email status updated');
    }

    public function deleteEmail($id)
    {
        DB::table('alert_emails')->where('id', $id)->delete();
        return back()->with('success', 'Email removed');
    }
}
