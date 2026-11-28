<?php

namespace App\Http\Controllers;

use App\Models\Timeline;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class TimelineController extends Controller
{
    public function create(): View
    {
        return view('timelines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $timeline = null;

        for ($attempt = 0; $attempt < 3 && $timeline === null; $attempt++) {
            $slug = $this->uniqueSlug($request->user(), $validated['title']);

            try {
                $timeline = $request->user()->timelines()->create([...$validated, 'slug' => $slug]);
            } catch (QueryException $exception) {
                if (! in_array($exception->errorInfo[0] ?? null, ['23000', '23505'], true)) {
                    throw $exception;
                }
            }
        }

        if ($timeline === null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'title' => 'A timeline could not be created with this title. Please try again.',
            ]);
        }

        return redirect()->route('timelines.show', $timeline)->with('status', 'Your timeline is ready.');
    }

    public function show(Request $request, int $timeline): View
    {
        $timeline = $request->user()->timelines()->with('events')->findOrFail($timeline);

        return view('timelines.show', compact('timeline'));
    }

    public function edit(Request $request, int $timeline): View
    {
        $timeline = $request->user()->timelines()->findOrFail($timeline);

        return view('timelines.edit', compact('timeline'));
    }

    public function update(Request $request, int $timeline): RedirectResponse
    {
        $timeline = $request->user()->timelines()->findOrFail($timeline);
        $validated = $request->validate($this->rules());
        $timeline->update($validated);

        return redirect()->route('timelines.show', $timeline)->with('status', 'Timeline updated.');
    }

    public function destroy(Request $request, int $timeline): RedirectResponse
    {
        $request->user()->timelines()->findOrFail($timeline)->delete();

        return redirect()->route('dashboard')->with('status', 'Timeline deleted.');
    }

    public function publicTimeline(User $user, string $slug): View
    {
        $timeline = $user->timelines()
            ->where('slug', $slug)
            ->where('visibility', 'public')
            ->with('events')
            ->firstOrFail();

        return view('timelines.public', compact('timeline'));
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', Rule::in(['personal', 'project', 'historical', 'custom'])],
            'visibility' => ['required', Rule::in(['public', 'private'])],
        ];
    }

    private function uniqueSlug(User $user, string $title, ?Timeline $ignore = null): string
    {
        $base = Str::slug($title) ?: 'timeline';
        $slug = $base;
        $suffix = 2;

        // Keep slugs unique for one owner while allowing an existing timeline
        // to retain ownership of its current slug during an update.
        while ($user->timelines()
            ->where('slug', $slug)
            ->when($ignore !== null, fn ($query) => $query->where('id', '!=', $ignore->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
