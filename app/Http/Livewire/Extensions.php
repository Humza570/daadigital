<?php

namespace App\Http\Livewire;
use Livewire\Component;
use App\Models\Extension;
use App\Models\SubCategory;
use Illuminate\Support\Str;

class Extensions extends Component
{
    //Subcategory
    public $subcategory_name;
    public $extensions;
    public $selected_subcategory_id;
    public $updateExtensionMode = false;
    protected $listeners = [
        'resetModalForms'
    ];
    public function resetModalForms()
    {
        $this->resetErrorBag();
        $this->extensions = null;
        $this->subcategory_name = null;
    }
    //SubCategory
    public function saveExtension()
    {
        $this->validate([
            'subcategory_name' => 'required|unique:extensions,extensions',
            'extensions' => 'required',
        ]);
        $extensions = new Extension();
        $extensions->parent_sub_category = $this->subcategory_name;
        $extensions->extensions = $this->extensions;
        $saved = $extensions->save();

        if ($saved) {
            $this->dispatchBrowserEvent('hideExtensionsModal');
            $this->extensions = null;
            $this->subcategory_name = null;
            $this->showToaster('Extension Successfully Added', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }
    //editsubcategory
    public function editextension($id)
    {
        $extensions = Extension::findOrfail($id);
        $this->selected_subcategory_id = $extensions->id;
        $this->extensions = $extensions->extensions;
        $this->subcategory_name = $extensions->parent_sub_category;
        $this->updateExtensionMode = true;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('showEditExtensionModal');
    }
    //updateSubCategory
    public function updateSubCategory()
    {
        if ($this->selected_subcategory_id) {
            $this->validate([
                'extensions' => 'required',
                'subcategory_name' => 'required|unique:extensions,extensions,' . $this->selected_subcategory_id,
            ]);
            $extensions = Extension::findOrfail($this->selected_subcategory_id);
            $extensions->parent_sub_category = $this->subcategory_name;
            $extensions->extensions = $this->extensions;
            $updated = $extensions->save();
            if ($updated) {
                $this->dispatchBrowserEvent('hideExtensionsModal');
                $this->updateExtensionMode = false;
                $this->showToaster('Extensions has been updated Successfully', 'success');
            } else {
                $this->showToaster('Something went wrong', 'error');
            }
        }
    }
    public function showToaster($message, $type)
    {
        return $this->dispatchBrowserEvent('showToaster', [
            'type' => $type,
            'message' => $message
        ]);
    }
    public function render()
    {
        $extensions = Extension::orderBy('ordering', 'asc')->get();
        return view('livewire.extensions',compact('extensions'));
    }
}
