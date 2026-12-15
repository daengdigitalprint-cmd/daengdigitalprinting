<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BankAccountController extends Controller
{
    /**
     * Display a listing of bank accounts
     */
    public function index()
    {
        // Tandai nomor contoh dari seeder: tidak ditampilkan ke pembeli
        $bankAccounts = BankAccount::ordered()->get()->map(function (BankAccount $account) {
            $account->setAttribute('is_placeholder', $account->isPlaceholder());
            return $account;
        });
        
        return Inertia::render('Admin/BankAccounts/Index', [
            'bankAccounts' => $bankAccounts
        ]);
    }

    /**
     * Show the form for creating a new bank account
     */
    public function create()
    {
        return Inertia::render('Admin/BankAccounts/Create');
    }

    /**
     * Store a newly created bank account
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        BankAccount::create($request->all());

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified bank account
     */
    public function edit(BankAccount $bankAccount)
    {
        return Inertia::render('Admin/BankAccounts/Edit', [
            'bankAccount' => $bankAccount
        ]);
    }

    /**
     * Update the specified bank account
     */
    public function update(Request $request, BankAccount $bankAccount)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'logo' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $bankAccount->update($request->all());

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil diperbarui!');
    }

    /**
     * Remove the specified bank account
     */
    public function destroy(BankAccount $bankAccount)
    {
        $bankAccount->delete();

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil dihapus!');
    }

    /**
     * Get active bank accounts for payment page
     */
    public function getActiveAccounts()
    {
        $bankAccounts = BankAccount::active()->real()->ordered()->get();
        
        return response()->json($bankAccounts);
    }
}
