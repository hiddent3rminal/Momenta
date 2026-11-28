<?php

namespace App\Http\Controllers;

use App\Models\Timeline;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function store(Request $request, int $timeline): RedirectResponse
    {
        $timeline = $request->user()->timelines()->findOrFail($timeline);
        $validated = $this->validated($request);
        $timeline->events()->create($validated);

        return redirect()->route('timelines.show', $timeline)->with('status', 'Event added.');
    }

    public function update(Request $request, int $timeline, int $event): RedirectResponse
    {
        $timeline = $request->user()->timelines()->findOrFail($timeline);
        $timeline->events()->findOrFail($event)->update($this->validated($request));

        return redirect()->route('timelines.show', $timeline)->with('status', 'Event updated.');
    }

    public function destroy(Request $request, int $timeline, int $event): RedirectResponse
    {
        $timeline = $request->user()->timelines()->findOrFail($timeline);
        $timeline->events()->findOrFail($event)->delete();

        return redirect()->route('timelines.show', $timeline)->with('status', 'Event deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'event_date' => ['required', 'date'],
        ]);
    }
}
