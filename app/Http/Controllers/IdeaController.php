<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdeaRequest;
use App\Models\Idea;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Ideas.index', [
            'ideas' => Auth::user()->Ideas
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Ideas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdeaRequest $request)
    {
        Auth::user()->Ideas()->create([
            'description' => request('idea'),
            'state' => 'pending',
        ]);


        return redirect('/Ideas');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        Gate::authorize('show', $idea);
        return view('Ideas.show', [
            'idea' => $idea
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        Gate::authorize('edit', $idea);
        return view('Ideas.edit', [
            'idea' => $idea
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdeaRequest $request, Idea $idea)
    {
        Gate::authorize('update',$idea);
        $idea->update([
            'description' => $request->validated('idea'),
        ]);

        return redirect("/Ideas/{$idea->id}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        Gate::authorize('destroy',$idea);
        $idea->delete();
        return redirect('/Ideas');
    }

    public function clear()
    {
        Auth::user()->Ideas()->delete();
        return redirect('/Ideas');
    }

}
