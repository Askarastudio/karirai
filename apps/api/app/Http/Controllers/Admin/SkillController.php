<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    /**
     * Display a listing of skills with related jobs count
     */
    public function index(Request $request)
    {
        $query = Skill::withCount('jobs');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $skills = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($skills, 200);
    }

    /**
     * Store a newly created skill with uniqueness validation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name',
            'category' => 'nullable|string|max:255',
        ]);

        $skill = Skill::create($validated);

        return response()->json([
            'message' => 'Skill created successfully',
            'skill' => $skill,
        ], 201);
    }

    /**
     * Display the specified skill with related jobs
     */
    public function show($id)
    {
        $skill = Skill::with('jobs')->findOrFail($id);

        return response()->json($skill, 200);
    }

    /**
     * Update the specified skill
     */
    public function update(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);
        
        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('skills', 'name')->ignore($skill->id),
            ],
            'category' => 'nullable|string|max:255',
        ]);

        $skill->update($validated);
        $skill->refresh();

        return response()->json([
            'message' => 'Skill updated successfully',
            'skill' => $skill,
        ], 200);
    }

    /**
     * Remove the specified skill with cascade check
     */
    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);
        
        // Check if skill has related jobs
        $jobCount = $skill->jobs()->count();

        if ($jobCount > 0) {
            return response()->json([
                'message' => "Cannot delete skill. It is associated with {$jobCount} job(s).",
                'job_count' => $jobCount,
            ], 422);
        }

        $skill->delete();

        return response()->json([
            'message' => 'Skill deleted successfully',
        ], 200);
    }

    /**
     * Manage job-skill relationships
     */
    public function attachJobs(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);
        
        $validated = $request->validate([
            'job_ids' => 'required|array',
            'job_ids.*' => 'exists:jobs,id',
        ]);

        $skill->jobs()->sync($validated['job_ids']);

        return response()->json([
            'message' => 'Job-skill relationships updated successfully',
            'skill' => $skill->load('jobs'),
        ], 200);
    }
}
