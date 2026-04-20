<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VulnerableController extends Controller
{
    public function index() {
        return view('pentest.index');
    }

    // XSS Vulnerability (Target: Dalfox)
    public function search(Request $request) {
        $keyword = $request->input('q');
        return view('pentest.search', compact('keyword'));
    }

    // Hidden Parameter / IDOR (Target: Paramspider)
    public function profile(Request $request) {
        $userId = 1; 
        $role = "Staff Operasional";

        // VULNERABILITY: ?debug_id=
        if ($request->has('debug_id')) {
            $userId = $request->input('debug_id');
            if ($userId == 1337) {
                $role = "Administrator Sistem";
            }
        }
        return view('pentest.profile', compact('userId', 'role'));
    }

    public function shop() {
        return view('pentest.shop');
    }

    // Price Manipulation (Target: Burp Suite)
    public function checkout(Request $request) {
        $item = $request->input('item');
        $price = $request->input('price');
        return view('pentest.success', compact('item', 'price'));
    }

    // SQL Injection (Target: SQLMap)
    public function members(Request $request) {
        $email = $request->input('email');
        $members = [];

        if ($email) {
            // VULNERABILITY: SQL Raw
            $query = "SELECT * FROM users WHERE email = '$email'";
            try {
                $members = DB::select($query); 
            } catch (\Exception $e) {}
        }
        return view('pentest.members', compact('members', 'email'));
    }

    public function updateBio(Request $request) {
        $id = $request->input('id');
        $name = $request->input('name');
        if ($id && $name) {
            // VULNERABILITY: SQL Update Injection
            $query = "UPDATE users SET name = '$name' WHERE id = $id";
            try {
                DB::statement($query);
                return redirect('/members')->with('status', 'Profil berhasil diperbarui.');
            } catch (\Exception $e) {
                return redirect('/members')->with('error', 'Gagal memproses permintaan.');
            }
        }
        return redirect('/members');
    }
}