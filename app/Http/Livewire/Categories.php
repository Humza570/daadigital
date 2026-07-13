<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\ChildSubCategory;
use Livewire\WithFileUploads;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use File;
use Illuminate\Validation\Rule;

class Categories extends Component
{
    use WithFileUploads;

    // Category
    public $category_name;
    public $selected_category_id;
    public $updateCategoryMode = false;

    // Subcategory
    public $upsubcategories = [];
    public $subcategory_name;
    public $parent_category;
    public $subcategory_tagline;
    public $subcategory_image;
    public $selected_subcategory_id;
    public $updateSubCategoryMode = false;

    // ChildSubcategory
    public $child_subcategory_name;
    public $sub_category;
    public $selected_child_subcategory_id;
    public $updateChildSubCategoryMode = false;

    protected $listeners = [
        'resetModalForms'
    ];

    public function resetModalForms()
    {
        $this->resetErrorBag();
        $this->parent_category = null;
        $this->subcategory_name = null;
        $this->category_name = null;
        $this->child_subcategory_name = null;
        $this->sub_category = null;
    }

    public function saveCategory()
    {
        $this->validate([
            'category_name' => 'required|unique:categories,category_name',
        ]);

        $slug = Str::slug($this->category_name);
        $category = new Category();
        $category->category_name = $this->category_name;
        $category->slug = $slug;

        if ($category->save()) {
            $this->dispatchBrowserEvent('hideCategoryModal');
            $this->category_name = null;
            $this->showToaster('New Category Successfully Added', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        $this->selected_category_id = $category->id;
        $this->category_name = $category->category_name;
        $this->updateCategoryMode = true;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('showEditCategoryModal');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        if ($category) {
            $category->delete();
            $this->showToaster('Category Deleted Successfully', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function updateCategory()
    {
        if ($this->selected_category_id) {
            $this->validate([
                'category_name' => 'required|unique:categories,category_name,' . $this->selected_category_id,
            ]);

            $slug = Str::slug($this->category_name);
            $category = Category::findOrFail($this->selected_category_id);
            $category->category_name = $this->category_name;
            $category->slug = $slug;

            if ($category->save()) {
                $this->dispatchBrowserEvent('hideCategoryModal');
                $this->updateCategoryMode = false;
                $this->showToaster('Category has been updated Successfully', 'success');
            } else {
                $this->showToaster('Something went wrong', 'error');
            }
        }
    }

    // SubCategory
    public function saveSubCategory()
    {
        $this->validate([
            'parent_category' => 'required',
            'subcategory_name' => [
                'required',
                Rule::unique('sub_categories')->where(function ($query) {
                    return $query->where('parent_category', $this->parent_category);
                })
            ],
            'subcategory_tagline' => 'required',
            'subcategory_image' => 'required|image',
        ]);

        $imageStore = date('YmdHis') . '_' . uniqid() . '.' . $this->subcategory_image->extension();
        $this->subcategory_image->storeAs('category', $imageStore);
        $subcategory = new SubCategory();
        $subcategory->parent_category = $this->parent_category;
        $subcategory->subcategory_name = $this->subcategory_name;
        $subcategory->subcategory_tagline = $this->subcategory_tagline;
        $subcategory->subcategory_image = $imageStore;
        $parentCategory = Category::find($this->parent_category);
        $parentCategoryName = $parentCategory ? $parentCategory->category_name : '';
        $subcategory->slug = Str::slug($parentCategoryName . '-' . $this->subcategory_name);

        if ($subcategory->save()) {
            $this->dispatchBrowserEvent('hideSubCategoryModal');
            $this->parent_category = null;
            $this->subcategory_name = null;
            $this->subcategory_tagline = null;
            $this->subcategory_image = null;
            $this->showToaster('New Subcategory Successfully Added', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function editSubCategory($id)
    {
        $subcategory = SubCategory::findOrFail($id);
        $this->selected_subcategory_id = $subcategory->id;
        $this->parent_category = $subcategory->parent_category;
        $this->subcategory_name = $subcategory->subcategory_name;
        $this->subcategory_tagline = $subcategory->subcategory_tagline;
        $this->subcategory_image = null;
        $this->updateSubCategoryMode = true;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('showEditSubCategoryModal');
    }

    public function deleteSubCategory($id)
    {
        $subcategory = SubCategory::findOrFail($id);
        if ($subcategory) {
            $destinationPath = public_path('Upload/category/') . $subcategory->subcategory_image;
            if (File::exists($destinationPath)) {
                File::delete($destinationPath);
            }
            if (File::exists($destinationPath)) {
                File::delete($destinationPath);
            }
            $subcategory->delete();
            $this->showToaster('SubCategory Deleted Successfully', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function updateSubCategory()
    {
        if ($this->selected_subcategory_id) {
            $this->validate([
                'parent_category' => 'required',
                'subcategory_name' => [
                    'required',
                    Rule::unique('sub_categories')->where(function ($query) {
                        return $query->where('parent_category', $this->parent_category);
                    })->ignore($this->selected_subcategory_id),
                ],
                'subcategory_tagline' => 'required',
                'subcategory_image' => 'image',
            ]);

            $subcategory = SubCategory::findOrFail($this->selected_subcategory_id);
            if ($this->subcategory_image) {
                $destinationPath = public_path('Upload/category/') . $subcategory->subcategory_image;
                if (File::exists($destinationPath)) {
                    File::delete($destinationPath);
                }
                $imageStore = date('YmdHis') . '_' . uniqid() . '.' . $this->subcategory_image->extension();
                $this->subcategory_image->storeAs('category', $imageStore);
                $subcategory->subcategory_image = $imageStore;
            }
            $subcategory->parent_category = $this->parent_category;
            $subcategory->subcategory_name = $this->subcategory_name;
            $parentCategory = Category::find($this->parent_category);
            $parentCategoryName = $parentCategory ? $parentCategory->category_name : '';
            $subcategory->slug = Str::slug($parentCategoryName . '-' . $this->subcategory_name);
            $subcategory->subcategory_tagline = $this->subcategory_tagline;

            if ($subcategory->save()) {
                $this->dispatchBrowserEvent('hideSubCategoryModal');
                $this->updateSubCategoryMode = false;
                $this->showToaster('Sub Category has been updated Successfully', 'success');
            } else {
                $this->showToaster('Something went wrong', 'error');
            }
        }
    }

    // ChildSubCategory
    public function saveChildSubCategory()
    {
        $this->validate([
            'parent_category' => 'required',
            'sub_category' => 'required',
            'child_subcategory_name' => [
                'required',
                Rule::unique('child_sub_categories')->where(function ($query) {
                    return $query->where('sub_category', $this->sub_category);
                })
            ],
        ]);

        $childSubCategory = new ChildSubCategory();
        $childSubCategory->parent_category = $this->parent_category;
        $childSubCategory->sub_category = $this->sub_category;
        $childSubCategory->child_subcategory_name = $this->child_subcategory_name;
        $parentCategory = SubCategory::find($this->sub_category);
        $parentCategoryName = $parentCategory ? $parentCategory->subcategory_name : '';
        $childSubCategory->slug = Str::slug($parentCategoryName . '-' . $this->child_subcategory_name);

        if ($childSubCategory->save()) {
            $this->dispatchBrowserEvent('hideChildSubCategoryModal');
            $this->parent_category = null;
            $this->sub_category = null;
            $this->child_subcategory_name = null;
            $this->showToaster('New Child Subcategory Successfully Added', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function editChildSubCategory($id)
    {
        $childSubCategory = ChildSubCategory::findOrFail($id);
        $this->selected_child_subcategory_id = $childSubCategory->id;
        $this->parent_category = $childSubCategory->parent_category;
        $this->sub_category = $childSubCategory->sub_category;
        $this->child_subcategory_name = $childSubCategory->child_subcategory_name;
        $this->upsubcategories = SubCategory::where('parent_category', $this->parent_category)->get();
        $this->updateChildSubCategoryMode = true;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('showEditChildSubCategoryModal');
    }

    public function deleteChildSubCategory($id)
    {
        $childSubCategory = ChildSubCategory::findOrFail($id);
        if ($childSubCategory) {
            $childSubCategory->delete();
            $this->showToaster('Child SubCategory Deleted Successfully', 'success');
        } else {
            $this->showToaster('Something went wrong', 'error');
        }
    }

    public function updateChildSubCategory()
    {
        if ($this->selected_child_subcategory_id) {
            $this->validate([
                'parent_category' => 'required',
                'sub_category' => 'required',
                'child_subcategory_name' => [
                    'required',
                    Rule::unique('child_sub_categories')->where(function ($query) {
                        return $query->where('sub_category', $this->sub_category);
                    })
                ],
            ]);

            $childSubCategory = ChildSubCategory::findOrFail($this->selected_child_subcategory_id);
            $childSubCategory->parent_category = $this->parent_category;
            $childSubCategory->sub_category = $this->sub_category;
            $childSubCategory->child_subcategory_name = $this->child_subcategory_name;
            $parentCategory = SubCategory::find($this->sub_category);
            $parentCategoryName = $parentCategory ? $parentCategory->subcategory_name : '';
            $childSubCategory->slug = Str::slug($parentCategoryName . '-' . $this->child_subcategory_name);

            if ($childSubCategory->save()) {
                $this->dispatchBrowserEvent('hideChildSubCategoryModal');
                $this->updateChildSubCategoryMode = false;
                $this->showToaster('Child Sub Category has been updated Successfully', 'success');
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

    public function updatedParentCategory($value)
    {
        $this->upsubcategories = SubCategory::where('parent_category', $value)->get();
    }

    public function render()
    {
        return view('livewire.categories', [
            'categories' => Category::orderBy('ordering', 'asc')->get(),
            'subcategories' => SubCategory::orderBy('ordering', 'asc')->get(),
            'childsubcategories' => ChildSubCategory::orderBy('ordering', 'asc')->get()
        ]);
    }
}
