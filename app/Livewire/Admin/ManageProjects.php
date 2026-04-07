<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Project;
use Illuminate\Support\Str;

class ManageProjects extends Component
{
    use WithFileUploads; // Enables secure file uploads

    // Form fields
    public $title, $description, $github_link, $live_link, $image;
    
    // List of projects
    public $projects;

    public function mount()
    {
        // Load projects when the page first loads
        $this->projects = Project::latest()->get();
    }

    public function saveProject()
    {
        // 1. Validate the input
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        // 2. Handle the image upload (saves to storage/app/public/projects)
        $imagePath = $this->image ? $this->image->store('projects', 'public') : null;

        // 3. Save to the database
        Project::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'description' => $this->description,
            'github_link' => $this->github_link,
            'live_link' => $this->live_link,
            'image_path' => $imagePath,
        ]);

        // 4. Reset form and refresh the project list
        $this->reset(['title', 'description', 'github_link', 'live_link', 'image']);
        $this->projects = Project::latest()->get();
        
        session()->flash('message', 'Project added successfully!');
    }

    public function render()
    {
        return view('livewire.admin.manage-projects');
    }
}