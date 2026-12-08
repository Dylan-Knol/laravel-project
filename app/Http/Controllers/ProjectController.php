<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
class ProjectController extends Controller
{
    public function index()
    {
        $projecten = Project::with('category')
            ->latest()
            ->get();

        return view('projecten.index', [
            'projecten' => $projecten
        ]);
    }

    public function aanbevolen()
    {
        $project = [
            'naam' => 'Reserveringssysteem',
            'taal' => 'PHP',
            'beschrijving' => 'Een applicatie waarmee gebruikers een reservering kunnen maken'
        ];

        return view('projecten.aanbevolen', [
            'project' => $project
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('naam')->get();

        return view('projecten.create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'naam' => ['required', 'string', 'min:3', 'max:100'],
                'beschrijving' => ['required', 'string', 'min:10', 'max:1000'],
                'taal' => ['required', 'in:PHP,JavaScript,C#'],
                'niveau' => ['required', 'in:beginner,gemiddeld,gevorderd'],
                'category_id' => ['required', 'exists:categories,id']
            ],
            [
                'naam.required' => 'Vul een naam in.',
                'naam.min' => 'De naam is te kort.',
                'naam.max' => 'De naam is te lang.',
                'beschrijving.required' => 'Vul een beschrijving in.',
                'beschrijving.min' => 'De beschrijving is te kort.',
                'beschrijving.max' => 'De beschrijving is te lang.',
                'taal.required' => 'Kies een programmeertaal.',
                'taal.in' => 'Kies een goede programmeertaal.',
                'niveau.required' => 'Kies een niveau.',
                'niveau.in' => 'Kies een goed niveau.'
            ]
        );

        $validated['afgerond'] = $request->boolean('afgerond');

        Project::create($validated);

        return redirect('/projecten')
            ->with('success', 'Het project is toegevoegd');
    }

    public function show(Project $project)
    {
        return view('projecten.show', [
            'project' => $project
        ]);
    }

    public function edit(Project $project)
    {
        $categories = Category::orderBy('naam')->get();

        return view('projecten.edit', [
            'project' => $project,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'naam' => ['required', 'string', 'min:3', 'max:100'],
            'beschrijving' => ['required', 'string', 'min:10', 'max:1000'],
            'taal' => ['required', 'in:PHP,JavaScript,C#'],
            'category_id' => ['required', 'exists:categories,id']
        ]);

        $validated['afgerond'] = $request->boolean('afgerond');

        $project->update($validated);

        return redirect()
            ->route('projecten.show', $project)
            ->with('success', 'Het project is aangepast');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()
            ->route('projecten.index')
            ->with('success', 'Het project is verwijderd');
    }
}