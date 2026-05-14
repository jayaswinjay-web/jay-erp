<?php

namespace App\Livewire\AnnaAi;

use App\Models\Company;
use App\Models\AnnaAiSkill;
use App\Models\AnnaAiTemplate;
use App\Services\AnnaAiService;
use Livewire\Component;

class Settings extends Component
{
    public $stats = [];
    public $skills = [];
    public $templates = [];
    public $showSkillForm = false;
    public $showTemplateForm = false;
    public $skillName = '';
    public $skillDescription = '';
    public $skillCategory = 'sales';
    public $skillTriggers = '';
    public $skillIsActive = true;
    public $editingSkillId = null;
    public $templateName = '';
    public $templateDescription = '';
    public $templateType = 'response';
    public $templateKeywords = '';
    public $templateResponse = '';
    public $editingTemplateId = null;

    public function mount()
    {
        $this->loadData();
    }

    protected function loadData()
    {
        $company = $this->getCurrentCompany();
        $annaAi = app(AnnaAiService::class);
        $this->stats = $annaAi->getStats($company);
        $this->skills = AnnaAiSkill::orderBy('category')->orderBy('name')->get()->toArray();
        $this->templates = AnnaAiTemplate::global()
            ->orWhere('company_id', $company->id)
            ->orderBy('name')
            ->get()
            ->toArray();
    }

    public function openSkillForm()
    {
        $this->showSkillForm = true;
        $this->resetSkillForm();
    }

    public function editSkill($id)
    {
        $skill = AnnaAiSkill::find($id);
        if ($skill) {
            $this->editingSkillId = $skill->id;
            $this->skillName = $skill->name;
            $this->skillDescription = $skill->description;
            $this->skillCategory = $skill->category;
            $this->skillTriggers = implode(', ', $skill->triggers);
            $this->skillIsActive = $skill->is_active;
            $this->showSkillForm = true;
        }
    }

    public function saveSkill()
    {
        $this->validate([
            'skillName' => 'required|string|max:255',
            'skillDescription' => 'required|string',
            'skillCategory' => 'required|string',
            'skillTriggers' => 'required|string',
        ]);

        $triggers = array_map('trim', explode(',', $this->skillTriggers));

        if ($this->editingSkillId) {
            $skill = AnnaAiSkill::find($this->editingSkillId);
            $skill->update([
                'name' => $this->skillName,
                'description' => $this->skillDescription,
                'category' => $this->skillCategory,
                'triggers' => $triggers,
                'is_active' => $this->skillIsActive,
            ]);
        } else {
            AnnaAiSkill::create([
                'name' => $this->skillName,
                'description' => $this->skillDescription,
                'category' => $this->skillCategory,
                'triggers' => $triggers,
                'is_active' => $this->skillIsActive,
            ]);
        }

        $this->resetSkillForm();
        $this->loadData();
    }

    public function deleteSkill($id)
    {
        AnnaAiSkill::find($id)?->delete();
        $this->loadData();
    }

    public function toggleSkill($id)
    {
        $skill = AnnaAiSkill::find($id);
        if ($skill) {
            $skill->update(['is_active' => !$skill->is_active]);
            $this->loadData();
        }
    }

    public function openTemplateForm()
    {
        $this->showTemplateForm = true;
        $this->resetTemplateForm();
    }

    public function editTemplate($id)
    {
        $template = AnnaAiTemplate::find($id);
        if ($template) {
            $this->editingTemplateId = $template->id;
            $this->templateName = $template->name;
            $this->templateDescription = $template->description ?? '';
            $this->templateType = $template->template_type;
            $this->templateKeywords = implode(', ', $template->content['keywords'] ?? []);
            $this->templateResponse = $template->content['response'] ?? '';
            $this->showTemplateForm = true;
        }
    }

    public function saveTemplate()
    {
        $this->validate([
            'templateName' => 'required|string|max:255',
            'templateType' => 'required|string',
            'templateKeywords' => 'required|string',
            'templateResponse' => 'required|string',
        ]);

        $keywords = array_map('trim', explode(',', $this->templateKeywords));
        $company = $this->getCurrentCompany();

        if ($this->editingTemplateId) {
            $template = AnnaAiTemplate::find($this->editingTemplateId);
            $template->update([
                'name' => $this->templateName,
                'description' => $this->templateDescription,
                'template_type' => $this->templateType,
                'content' => [
                    'keywords' => $keywords,
                    'response' => $this->templateResponse,
                ],
            ]);
        } else {
            AnnaAiTemplate::create([
                'name' => $this->templateName,
                'description' => $this->templateDescription,
                'template_type' => $this->templateType,
                'content' => [
                    'keywords' => $keywords,
                    'response' => $this->templateResponse,
                ],
                'company_id' => $company->id,
            ]);
        }

        $this->resetTemplateForm();
        $this->loadData();
    }

    public function deleteTemplate($id)
    {
        AnnaAiTemplate::find($id)?->delete();
        $this->loadData();
    }

    protected function resetSkillForm()
    {
        $this->editingSkillId = null;
        $this->skillName = '';
        $this->skillDescription = '';
        $this->skillCategory = 'sales';
        $this->skillTriggers = '';
        $this->skillIsActive = true;
        $this->showSkillForm = false;
    }

    protected function resetTemplateForm()
    {
        $this->editingTemplateId = null;
        $this->templateName = '';
        $this->templateDescription = '';
        $this->templateType = 'response';
        $this->templateKeywords = '';
        $this->templateResponse = '';
        $this->showTemplateForm = false;
    }

    public function render()
    {
        return view('livewire.anna-ai.settings');
    }

    protected function getCurrentCompany(): Company
    {
        $companyId = session('active_company_id');
        if ($companyId) {
            return Company::find($companyId);
        }
        return auth()->user()->companies->first();
    }
}
