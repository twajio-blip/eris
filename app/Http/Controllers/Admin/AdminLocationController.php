<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class AdminLocationController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Location::query();

        if ($search = trim((string) $request->query('search'))) {
            $query->where('LOCATION', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['active', 'deactive'], true)) {
                $query->where('STATUS', $status);
            }
        }

        $locations = $query->orderBy('LOCATION')->paginate(15)->withQueryString();

        return view('admin.locations.index', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'LOCATION' => 'required|string|max:150|unique:tbllocation,LOCATION',
            'STATUS'   => 'required|in:active,deactive',
        ]);

        $validated['LOCATION'] = trim($validated['LOCATION']);

        Location::create($validated);

        return Redirect::route('admin.locations.index')
            ->with('success', 'Location added successfully.');
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'LOCATION' => [
                'required',
                'string',
                'max:150',
                Rule::unique('tbllocation', 'LOCATION')->ignore($location->LOCATIONID, 'LOCATIONID'),
            ],
            'STATUS' => 'required|in:active,deactive',
        ]);

        $validated['LOCATION'] = trim($validated['LOCATION']);

        $location->update($validated);

        return Redirect::route('admin.locations.index')
            ->with('success', 'Location updated successfully.');
    }

    public function toggleStatus(Location $location): RedirectResponse
    {
        $this->ensureAdmin();

        $location->STATUS = $location->STATUS === 'active' ? 'deactive' : 'active';
        $location->save();

        return Redirect::back()->with('success', "Location status changed to {$location->STATUS}.");
    }

    public function destroy(Location $location): RedirectResponse
    {
        $this->ensureAdmin();

        $location->delete();

        return Redirect::route('admin.locations.index')
            ->with('success', 'Location deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        if (session()->has('company_id') || !session()->has('admin_user_id')) {
            abort(403, 'Only administrators can manage locations.');
        }
    }
}