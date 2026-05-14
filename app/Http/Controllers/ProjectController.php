<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use ScopesCompany;

    protected $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $projects = Project::where('company_id', $company->id)->paginate(20);
        return view('projects/projects.index', compact('projects'));
    }

    public function create()
    {
        
        return view('projects/projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $company = $this->currentCompany();
        
        $project = $this->projectService->create($company, $request->validated());
        return redirect()->route('projects.index')->with('success', 'Project created successfully');
    }

    public function show(Project $project)
    {
        
        return view('projects/projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        
        return view('projects/projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        
        $this->projectService->update($project, $request->validated());
        return redirect()->route('projects.index')->with('success', 'Project updated successfully');
    }

    public function destroy(Project $project)
    {
        
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully');
    }

    public function kanban()
    {
        $company = $this->currentCompany();
        
        $projects = Project::where('company_id', $company->id)->get();
        return view('projects/projects.kanban', compact('projects'));
    }

    public function gantt()
    {
        $company = $this->currentCompany();
        
        $projects = Project::where('company_id', $company->id)->with('tasks')->get();
        return view('projects/projects.gantt', compact('projects'));
    }

    public function profitability(Project $project)
    {
        
        $data = $this->projectService->getProfitability($project);
        return view('projects/projects.profitability', compact('project', 'data'));
    }
}
