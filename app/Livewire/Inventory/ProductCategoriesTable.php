<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProductCategory;

class ProductCategoriesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showForm = false;
    public $editId = null;
    public $name = '';
    public $description = '';
    public $parentId = '';
    public $status = 'active';
    public $deleteId = null;
    public $showDeleteConfirm = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parentId' => 'nullable|exists:product_categories,id',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit($id)
    {
        $category = ProductCategory::find($id);
        if ($category) {
            $this->editId = $category->id;
            $this->name = $category->name ?? '';
            $this->description = $category->description ?? '';
            $this->parentId = $category->parent_id ?? '';
            $this->status = $category->status ?? 'active';
            $this->showForm = true;
        }
    }

    public function save()
    {
        $this->validate();
        $data = [
            'company_id' => session('active_company_id'),
            'name' => $this->name,
            'description' => $this->description,
            'parent_id' => $this->parentId ?: null,
            'status' => $this->status,
        ];
        if ($this->editId) {
            ProductCategory::find($this->editId)->update($data);
            session()->flash('success', 'Category updated successfully');
        } else {
            ProductCategory::create($data);
            session()->flash('success', 'Category created successfully');
        }
        $this->resetForm();
        $this->showForm = false;
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            ProductCategory::find($this->deleteId)->delete();
            session()->flash('success', 'Category deleted successfully');
        }
        $this->showDeleteConfirm = false;
        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->name = '';
        $this->description = '';
        $this->parentId = '';
        $this->status = 'active';
        $this->showForm = false;
    }

    public function render()
    {
        $query = ProductCategory::query();
        $companyId = session('active_company_id'); if ($companyId) {
            $query->where('company_id', session('active_company_id'));
        }
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        $categories = $query->latest()->paginate(20);
        $parentCategories = ProductCategory::where('company_id', session('active_company_id') ?? '')->get();
        return view('livewire.inventory.product-categories-table', ['categories' => $categories, 'parentCategories' => $parentCategories]);
    }
}
