<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller {
    public function index(Request $request) {
        $query = Event::with(['organizer', 'categories', 'participants'])->latest('date');
        if ($request->filled('category')) {
            $query->whereHas('categories', fn($q) => $q->where('categories.id', $request->category));
        }
        return view('events.index', [
            'events' => $query->get(),
            'categories' => Category::all(),
        ]);
    }

    public function show(Event $event) {
        $event->load(['organizer', 'categories', 'participants']);
        return view('events.show', compact('event'));
    }

    public function create() {
        return view('events.create', ['categories' => Category::all()]);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'lieu' => 'required|string|max:255',
            'cover' => 'nullable|image|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ]);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $event = $request->user()->organizedEvents()->create($data);
        $event->categories()->sync($request->input('categories', []));

        return redirect()->route('events.show', $event)->with('success', 'Événement créé !');
    }

    public function edit(Event $event) {
        Gate::authorize('update', $event);
        return view('events.edit', [
            'event' => $event,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, Event $event) {
        Gate::authorize('update', $event);

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'lieu' => 'required|string|max:255',
            'cover' => 'nullable|image|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ]);

        if ($request->hasFile('cover')) {
            if ($event->cover_path) {
                Storage::disk('public')->delete($event->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $event->update($data);
        $event->categories()->sync($request->input('categories', []));

        return redirect()->route('events.show', $event)->with('success', 'Événement mis à jour !');
    }

    public function destroy(Event $event) {
        Gate::authorize('delete', $event);
        if ($event->cover_path) {
            Storage::disk('public')->delete($event->cover_path);
        }
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Événement supprimé.');
    }

    public function toggleParticipate(Request $request, Event $event) {
        $user = $request->user();
        if ($event->participants()->where('user_id', $user->id)->exists()) {
            $event->participants()->detach($user->id);
            $msg = 'Inscription annulée.';
        } else {
            $event->participants()->syncWithoutDetaching([$user->id]);
            $msg = 'Inscription confirmée !';
        }
        return back()->with('success', $msg);
    }
}