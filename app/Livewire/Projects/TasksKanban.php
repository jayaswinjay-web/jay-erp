<?php

namespace App\Livewire\Projects;

use Livewire\Component;

class TasksKanban extends Component
{
    public $stages = ['todo', 'in-progress', 'review', 'done'];
    
    public $tasks = [];

    public function mount()
    {
        $this->tasks = [
            'todo' => [
                ['id' => 1, 'title' => 'Design Homepage', 'project' => 'Website Redesign'],
            ],
            'in-progress' => [
                ['id' => 2, 'title' => 'Develop API', 'project' => 'Mobile App'],
            ],
            'review' => [],
            'done' => [],
        ];
    }

    public function render()
    {
        return view('livewire.projects.tasks-kanban');
    }
}