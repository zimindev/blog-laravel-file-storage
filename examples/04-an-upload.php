<?php

public function store(Request $request): RedirectResponse
{
    $request->validate([
        'photo' => ['required', 'image', 'mimes:jpg,png,webp', 'max:5120', 'dimensions:max_width=6000'],
    ]);

    $path = $request->file('photo')->store('photos', 'public');
    $request->user()->photos()->create(['path' => $path]);

    return back()->with('status', 'Saved');
}
