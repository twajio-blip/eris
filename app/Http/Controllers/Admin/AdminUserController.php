<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErisUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = ErisUser::query();

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('FULLNAME', 'like', "%{$search}%")
                  ->orWhere('USERNAME', 'like', "%{$search}%")
                  ->orWhere('ROLE', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            $query->where('ROLE', $role);
        }

        $users = $query
            ->orderByDesc('USERID')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'FULLNAME' => 'required|string|max:90',
            'USERNAME' => 'required|string|max:90|unique:tblusers,USERNAME',
            'ROLE'     => 'required|in:Administrator,Staff',
            'PASS'     => 'required|string|min:6|max:255|confirmed',
        ]);

        ErisUser::create([
            'USERID'      => (string) Str::ulid(),
            'FULLNAME'    => $validated['FULLNAME'],
            'USERNAME'    => $validated['USERNAME'],
            'ROLE'        => $validated['ROLE'],
            'PASS'        => Hash::make($validated['PASS']),
            'PICLOCATION' => '',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user created successfully.');
    }

    public function edit(ErisUser $user)
    {
        $this->ensureAdmin();

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, ErisUser $user)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'FULLNAME' => 'required|string|max:90',
            'USERNAME' => 'required|string|max:90|unique:tblusers,USERNAME,' . $user->USERID . ',USERID',
            'ROLE'     => 'required|in:Administrator,Staff',
            'PASS'     => 'nullable|string|min:6|max:255|confirmed',
        ]);

        $data = [
            'FULLNAME' => $validated['FULLNAME'],
            'USERNAME' => $validated['USERNAME'],
            'ROLE'     => $validated['ROLE'],
        ];

        if (!empty($validated['PASS'])) {
            $data['PASS'] = Hash::make($validated['PASS']);
        }

        $user->update($data);

        // Keep top-bar session name/role in sync if editing own account
        if ((int) session('admin_user_id') === (int) $user->USERID) {
            session([
                'admin_user_name' => $user->FULLNAME ?: $user->USERNAME,
                'admin_user_role' => $user->ROLE,
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user updated successfully.');
    }

    public function destroy(ErisUser $user)
    {
        $this->ensureAdmin();

        if ((int) session('admin_user_id') === (int) $user->USERID) {
            return redirect()->route('admin.users.index')
                ->withErrors(['user' => 'You cannot delete your own currently signed-in account.']);
        }

        if (ErisUser::count() <= 1) {
            return redirect()->route('admin.users.index')
                ->withErrors(['user' => 'At least one admin user account must remain in the system.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        if (session()->has('company_id')) {
            abort(403, 'Only administrators can manage panel users.');
        }
    }
}