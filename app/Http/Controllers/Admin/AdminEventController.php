<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = Event::query();

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('TITLE', 'like', "%{$search}%")
                    ->orWhere('CATEGORY', 'like', "%{$search}%")
                    ->orWhere('SUMMARY', 'like', "%{$search}%")
                    ->orWhere('LOCATION', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('CATEGORY', $category);
        }

        if ($status = $request->query('status')) {
            if (in_array($status, ['active', 'deactive'], true)) {
                $query->where('STATUS', $status);
            }
        }

        $events = $query
            ->orderByDesc('EVENT_DATE')
            ->orderByDesc('CREATED_AT')
            ->orderByDesc('EVENTID')
            ->paginate(12)
            ->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $event = new Event([
            'CATEGORY' => 'Job Circular',
            'STATUS' => 'active',
            'IS_FREE' => true,
        ]);

        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get();

        return view('admin.events.form', compact('event', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'TITLE' => 'required|string|max:200',
            'CATEGORY' => 'required|string|max:100',
            'SUMMARY' => 'nullable|string|max:300',
            'DESCRIPTION' => 'required|string',
            'LOCATION' => 'nullable|string|max:150',
            'IS_FREE' => 'required|boolean',
            'FEE' => 'nullable|required_if:IS_FREE,0|integer|min:0|max:1000000',
            'CONTACT' => 'nullable|string|max:150',
            'EVENT_DATE' => 'nullable|date',
            'END_DATE' => 'nullable|date|after_or_equal:EVENT_DATE',
            'STATUS' => 'required|in:active,deactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $validated['DESCRIPTION'] = $this->sanitizeDescription($validated['DESCRIPTION']);

        if (trim(strip_tags($validated['DESCRIPTION'])) === '' && ! str_contains($validated['DESCRIPTION'], '<img')) {
            return Redirect::back()->withInput()->withErrors(['DESCRIPTION' => 'Please enter event details.']);
        }

        if ($request->boolean('IS_FREE')) {
            $validated['FEE'] = null;
        }

        if ($request->hasFile('image')) {
            $storedPath = $request->file('image')->store('events', 'public');
            $validated['IMAGE_PATH'] = 'storage/'.$storedPath;
        }

        unset($validated['image']);
        $validated['CREATED_AT'] = now();

        Event::create($validated);

        return Redirect::route('admin.events.index')
            ->with('success', 'Event / Circular published successfully.');
    }

    public function edit(Event $event)
    {
        $this->ensureAdmin();

        $locations = Location::where('STATUS', 'active')->orderBy('LOCATION')->get();

        return view('admin.events.form', compact('event', 'locations'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'TITLE' => 'required|string|max:200',
            'CATEGORY' => 'required|string|max:100',
            'SUMMARY' => 'nullable|string|max:300',
            'DESCRIPTION' => 'required|string',
            'LOCATION' => 'nullable|string|max:150',
            'IS_FREE' => 'required|boolean',
            'FEE' => 'nullable|required_if:IS_FREE,0|integer|min:0|max:1000000',
            'CONTACT' => 'nullable|string|max:150',
            'EVENT_DATE' => 'nullable|date',
            'END_DATE' => 'nullable|date|after_or_equal:EVENT_DATE',
            'STATUS' => 'required|in:active,deactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'remove_image' => 'nullable|boolean',
        ]);

        $validated['DESCRIPTION'] = $this->sanitizeDescription($validated['DESCRIPTION']);

        if (trim(strip_tags($validated['DESCRIPTION'])) === '' && ! str_contains($validated['DESCRIPTION'], '<img')) {
            return Redirect::back()->withInput()->withErrors(['DESCRIPTION' => 'Please enter event details.']);
        }

        if ($request->boolean('IS_FREE')) {
            $validated['FEE'] = null;
        }

        if ($request->boolean('remove_image') && $event->IMAGE_PATH) {
            $this->deleteStoredImage($event->IMAGE_PATH);
            $validated['IMAGE_PATH'] = null;
        }

        if ($request->hasFile('image')) {
            if ($event->IMAGE_PATH) {
                $this->deleteStoredImage($event->IMAGE_PATH);
            }
            $storedPath = $request->file('image')->store('events', 'public');
            $validated['IMAGE_PATH'] = 'storage/'.$storedPath;
        }

        unset($validated['image'], $validated['remove_image']);

        $event->update($validated);

        return Redirect::route('admin.events.index')
            ->with('success', 'Event / Circular updated successfully.');
    }

    public function toggleStatus(Event $event): RedirectResponse
    {
        $this->ensureAdmin();

        $event->STATUS = $event->STATUS === 'active' ? 'deactive' : 'active';
        $event->save();

        return Redirect::back()->with('success', "Event status changed to {$event->STATUS}.");
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->ensureAdmin();

        if ($event->IMAGE_PATH) {
            $this->deleteStoredImage($event->IMAGE_PATH);
        }

        $event->delete();

        return Redirect::route('admin.events.index')
            ->with('success', 'Event / Circular deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        if (session()->has('company_id') || ! session()->has('admin_user_id')) {
            abort(403, 'Only administrators can manage events.');
        }
    }

    private function deleteStoredImage(string $imagePath): void
    {
        $relative = preg_replace('#^(public/)?storage/#', '', ltrim(str_replace('\\', '/', $imagePath), '/'));
        if ($relative !== '' && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }

    /**
     * Strip unsafe tags/attributes while preserving rich-text formatting HTML.
     */
    private function sanitizeDescription(string $html): string
    {
        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select|meta|link|base)\b[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select|meta|link|base)\b[^>]*\/?>#is', '', $html) ?? $html;
        $html = preg_replace('#\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html) ?? $html;
        $html = preg_replace('#\s+(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data:(?!image/))\s*:.*?\2#i', ' $1=$2#$2', $html) ?? $html;

        return trim($html);
    }
}
