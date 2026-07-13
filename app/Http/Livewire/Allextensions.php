<?php

namespace App\Http\Livewire;

use App\Models\Category;
use App\Models\ChildSubCategory;
use Livewire\Component;
use App\Models\Extension;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
class Allextensions extends Component
{
    public $parent_sub_category;
    public $compatiblewith;
    public $compatiblebrowser;
    public $allextensions;
    public $software;
    public $framework;
    public $selected_subcategory_id;
    public $child_sub_category;
    public $updateExtensionMode = false;
    public $parentCategories;
    public $subCategories = [];
    public $childSubCategories = [];
    public $selectedParentCategory = null;

    protected $listeners = [
        'resetModalForms'
    ];

    public function mount()
    {
        $this->parentCategories = Category::all();
    }

    public function updatedSelectedParentCategory($value)
    {
        $this->selectedParentCategory = $value;
        $this->loadSubcategories();
    }

    public function updatedParentSubCategory($value)
    {
        $this->parent_sub_category = $value;
        $this->loadChildSubcategories();
    }

    public function loadSubcategories()
    {
        if ($this->selectedParentCategory) {
            $this->subCategories = SubCategory::where('parent_category', $this->selectedParentCategory)->get();
        } else {
            $this->subCategories = [];
        }
    }

    public function loadChildSubcategories()
    {
        if ($this->parent_sub_category) {
            $this->childSubCategories = ChildSubCategory::where('sub_category', $this->parent_sub_category)->get();
        } else {
            $this->childSubCategories = [];
        }
    }

    public function resetModalForms()
    {
        $this->resetErrorBag();
        $this->allextensions = null;
        $this->software = null;
        $this->framework = null;
        $this->parent_sub_category = null;
        $this->compatiblewith = null;
        $this->compatiblebrowser = null;
        $this->selectedParentCategory = null;
        $this->subCategories = [];
        $this->childSubCategories = [];
        $this->child_sub_category=null;
    }

    public function saveExtension()
    {
        $this->validate([
            'parent_sub_category' => 'required',
            'child_sub_category' => [
                'nullable',
                Rule::unique('extensions')->where(function ($query) {
                    $query->where('parent_sub_category', $this->parent_sub_category);
                }),
            ],
            'allextensions' => 'required',
        ], [
            'child_sub_category.unique' => 'The combination of parent_sub_category and child_sub_category must be unique.',
        ]);

        $extensions = new Extension();
        $extensions->parent_sub_category = $this->parent_sub_category;
        $extensions->child_sub_category = $this->child_sub_category;
        $extensions->extensions = $this->allextensions;
        $extensions->compatiblewith = $this->compatiblewith;
        $extensions->software = $this->software;
        $extensions->framework = $this->framework;
        $extensions->compatiblebrowser = $this->compatiblebrowser;
        $saved = $extensions->save();

        if ($saved) {
            $this->dispatchBrowserEvent('hideExtensionsModal');
            $this->resetModalForms();
            $this->showToaster('Extension Successfully Added', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function editextension($id)
    {
        $extensions = Extension::findOrFail($id);
        $this->selected_subcategory_id = $extensions->id;
        $this->allextensions = $extensions->extensions;
        $this->parent_sub_category = $extensions->parent_sub_category;
        $this->child_sub_category = $extensions->child_sub_category;
        $this->compatiblewith = $extensions->compatiblewith;
        $this->compatiblebrowser = $extensions->compatiblebrowser;
        $this->software = $extensions->software;
        $this->framework = $extensions->framework;
        $this->selectedParentCategory = $extensions->subcategory->parent_category;
        $this->loadSubcategories();
        $this->loadChildSubcategories();
        $this->updateExtensionMode = true;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('showEditExtensionModal');
    }

    public function updateSubCategory()
    {
        if ($this->selected_subcategory_id) {
            $this->validate([
                'allextensions' => [
                    'required'
                ],
                'parent_sub_category' => 'required|unique:extensions,extensions,' . $this->selected_subcategory_id,
            ]);

            $extensions = Extension::findOrFail($this->selected_subcategory_id);
            $extensions->parent_sub_category = $this->parent_sub_category;
            $extensions->child_sub_category = $this->child_sub_category;
            $extensions->extensions = $this->allextensions;
            $extensions->compatiblewith = $this->compatiblewith;
            $extensions->compatiblebrowser = $this->compatiblebrowser;
            $extensions->software = $this->software;
            $extensions->framework = $this->framework;
            $updated = $extensions->save();

            if ($updated) {
                $this->dispatchBrowserEvent('hideExtensionsModal');
                $this->updateExtensionMode = false;
                $this->resetModalForms();
                $this->showToaster('Extensions have been updated successfully', 'success');
            } else {
                $this->showToaster('Something went wrong', 'error');
            }
        }
    }

    public function showToaster($message, $type)
    {
        $this->dispatchBrowserEvent('showToaster', [
            'type' => $type,
            'message' => $message
        ]);
    }

    public function render()
    {
        $extensions = Extension::orderBy('created_at', 'asc')->get();
        return view('livewire.allextensions', compact('extensions'));
    }
}
