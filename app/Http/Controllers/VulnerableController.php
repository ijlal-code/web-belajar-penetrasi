<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class VulnerableController extends Controller
{
    // Halaman Utama
    public function index() {
        return view('pentest.index');
    }

    // Rentan terhadap Reflected XSS (Target: Dalfox)
    public function search(Request $request) {
        $keyword = $request->input('q');
        return view('pentest.search', compact('keyword'));
    }

    // Rentan terhadap Hidden Parameter / IDOR (Target: Paramspider)
    public function profile(Request $request) {
        // Normalnya user hanya melihat profilnya sendiri (misal ID 1)
        $userId = 1; 
        $role = "Regular User";

        // VULNERABILITY: Parameter tersembunyi '?debug_id=' bisa memanipulasi profil
        if ($request->has('debug_id')) {
            $userId = $request->input('debug_id');
            if ($userId == 1337) {
                $role = "Super Admin";
            }
        }

        return view('pentest.profile', compact('userId', 'role'));
    }

    // Halaman Toko
    public function shop() {
        return view('pentest.shop');
    }

    // Rentan terhadap Business Logic/Parameter Tampering (Target: Burp Suite)
    public function checkout(Request $request) {
        $itemName = $request->input('item');
        $price = $request->input('price'); // VULNERABILITY: Harga dipercaya dari input form pengguna

        return "Berhasil membeli $itemName seharga Rp. $price. Silakan cek email untuk tagihan.";
    }

    // Rentan terhadap SQL Injection (Membaca Data - Target: SQLMap / Manual)
    public function members(Request $request) {
        $email = $request->input('email');
        $members = [];

        if ($email) {
            // VULNERABILITY: Menggunakan Raw Query & String Concatenation. 
            // Input dari user langsung dimasukkan ke dalam sintaks SQL tanpa filter.
            $query = "SELECT * FROM users WHERE email = '$email'";
            
            try {
                // Eksekusi query mentah
                $members = DB::select($query); 
            } catch (\Exception $e) {
                // Dibiarkan kosong agar tampilan error tidak muncul (Blind/Normal look)
                // Tools harus mencari tahu sendiri jika terjadi error
            }
        }

        return view('pentest.members', compact('members', 'email'));
    }

    // Rentan terhadap SQL Injection (Mengedit Data / Update)
    public function updateBio(Request $request) {
        $id = $request->input('id');
        $name = $request->input('name'); // Anggap kita mau update nama user berdasarkan ID

        if ($id && $name) {
            // VULNERABILITY: SQL Injection pada operasi UPDATE.
            // Seseorang bisa memanipulasi ID untuk mengupdate data orang lain, 
            // atau memanipulasi query 'name' untuk mengubah struktur query.
            $query = "UPDATE users SET name = '$name' WHERE id = $id";
            
            try {
                DB::statement($query);
                return redirect('/members')->with('success', 'Nama berhasil diupdate!');
            } catch (\Exception $e) {
                return redirect('/members')->with('error', 'Gagal update.');
            }
        }
        return redirect('/members');
    }
}