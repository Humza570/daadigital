<div>
    <div class="container-fluid">
        <div class="row">
            <!-- Categories Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Categories</h4>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#addCategoryModal">Add Category</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Category Name</th>
                                        <th scope="col">No of Sub Categories</th>
                                        <th class="w-1">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                    <tr>
                                        <td>{{ $category->category_name }}</td>
                                        <td>{{ $category->subcategory->count() }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-primary mx-1" wire:click.prevent="editCategory({{ $category->id }})">Edit</button>
                                                <button class="btn btn-sm btn-danger" wire:click.prevent="deleteCategory({{ $category->id }})">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3">No Category found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Child Sub Categories Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Child Sub Categories</h4>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#addChildSubCategoryModal">Add Child Sub Category</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">ChildSubCategory</th>
                                        <th scope="col">Sub Category</th>
                                        <th scope="col">Category</th>
                                        <th class="w-1">No of Products</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($childsubcategories as $childsubcategory)
                                    <tr>
                                        <td>{{ $childsubcategory->child_subcategory_name }}</td>
                                        <td>{{ $childsubcategory->parentsubcategory->subcategory_name }}</td>
                                        <td>{{ $childsubcategory->parentcategory->category_name }}</td>
                                        <td>0</td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-primary mx-1" wire:click.prevent="editChildSubCategory({{ $childsubcategory->id }})">Edit</button>
                                                <button class="btn btn-sm btn-danger" wire:click.prevent="deleteChildSubCategory({{ $childsubcategory->id }})">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5">No Child Subcategory found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sub Categories Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Sub Categories</h4>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#addSubCategoryModal">Add Sub Category</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">SubCategory</th>
                                        <th scope="col">Parent Category</th>
                                        <th class="w-1">No of Child Sub Categories</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($subcategories as $subcategory)
                                    <tr>
                                        <td>{{ $subcategory->subcategory_name }}</td>
                                        <td>{{ $subcategory->parentcategory->category_name }}</td>
                                        <td>{{ $subcategory->childsubcategory()->count() }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-primary mx-1" wire:click.prevent="editSubCategory({{ $subcategory->id }})">Edit</button>
                                                <button class="btn btn-sm btn-danger" wire:click.prevent="deleteSubCategory({{ $subcategory->id }})">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4">No Subcategory found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Category Modal -->
        <div wire:ignore.self class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addCategoryModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title" id="addCategoryModalTitle">{{ $updateCategoryMode ? 'Update Category' : 'Add Category' }}</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <form method="POST" class="form-horizontal" @if ($updateCategoryMode) wire:submit.prevent="updateCategory" @else wire:submit.prevent="saveCategory" @endif>
                            @if ($updateCategoryMode)
                            <input type="hidden" wire:model="selected_category_id">
                            @endif
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="category_name" class="text-right control-label col-form-label">Category Name</label>
                                        <input type="text" class="form-control" id="category_name" placeholder="Name" wire:model="category_name">
                                        <span class="text-danger">@error('category_name') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="border-top card-body d-flex justify-content-end">
                                        <button type="button" class="btn btn-danger mr-2" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">{{ $updateCategoryMode ? 'Update' : 'Save' }}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Subcategory Modal -->
        <div wire:ignore.self class="modal" id="addSubCategoryModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $updateSubCategoryMode ? 'Update Subcategory' : 'Add Subcategory' }}</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <form method="POST" class="form-horizontal" @if ($updateSubCategoryMode) wire:submit.prevent="updateSubCategory" @else wire:submit.prevent="saveSubCategory" @endif>
                            @if ($updateSubCategoryMode)
                            <input type="hidden" wire:model="selected_subcategory_id">
                            @endif
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="parent_category" class="text-right control-label col-form-label">Parent Category Type</label>
                                        <select class="form-control" name="parent_category" id="parent_category" wire:model="parent_category">
                                            @if (!$updateSubCategoryMode)
                                            <option value="">No Selected</option>
                                            @endif
                                            @foreach (\App\Models\Category::all() as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">@error('parent_category') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="subcategory_name" class="text-right control-label col-form-label">Subcategory Name</label>
                                        <input type="text" class="form-control" id="subcategory_name" placeholder="Name" wire:model="subcategory_name">
                                        <span class="text-danger">@error('subcategory_name') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="subcategory_tagline" class="text-right control-label col-form-label">Tagline</label>
                                        <input type="text" class="form-control" id="subcategory_tagline" placeholder="At Least 6 words" wire:model="subcategory_tagline">
                                        <span class="text-danger">@error('subcategory_tagline') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="subcategory_image" class="text-right control-label col-form-label">Upload Banner Image</label>
                                        <input type="file" class="form-control" id="subcategory_image" wire:model="subcategory_image">
                                        <span class="text-danger">@error('subcategory_image') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                            </div>
                            <div class="border-top row">
                                <div class="card-body d-flex justify-content-end">
                                    <button type="button" class="btn btn-danger mr-2" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">{{ $updateSubCategoryMode ? 'Update' : 'Save' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Child Subcategory Modal -->
        <div wire:ignore.self class="modal" id="addChildSubCategoryModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $updateChildSubCategoryMode ? 'Update Child Subcategory' : 'Add Child Subcategory' }}</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal Body -->
                    <div class="modal-body">
                        <form method="POST" class="form-horizontal" @if ($updateChildSubCategoryMode) wire:submit.prevent="updateChildSubCategory" @else wire:submit.prevent="saveChildSubCategory" @endif>
                            @if ($updateChildSubCategoryMode)
                            <input type="hidden" wire:model="selected_child_subcategory_id">
                            @endif
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="parent_category" class="text-right control-label col-form-label">Parent Category Type</label>
                                        <select class="form-control" name="parent_category" id="parent_category" wire:model="parent_category">
                                            @if (!$updateChildSubCategoryMode)
                                            <option value="">No Selected</option>
                                            @endif
                                            @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">@error('parent_category') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="sub_category" class="text-right control-label col-form-label">Sub Category Type</label>
                                        <select class="form-control" name="sub_category" id="sub_category" wire:model="sub_category">
                                            @if (!$updateChildSubCategoryMode)
                                            <option value="">No Selected</option>
                                            @foreach ($upsubcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
                                            @endforeach
                                            @else
                                            @foreach ($upsubcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        <span class="text-danger">@error('sub_category') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="child_subcategory_name" class="text-right control-label col-form-label">ChildSubcategory Name</label>
                                        <input type="text" class="form-control" id="child_subcategory_name" placeholder="Name" wire:model="child_subcategory_name">
                                        <span class="text-danger">@error('child_subcategory_name') {{ $message }} @enderror</span>
                                    </div>
                                </div>
                            </div>
                            <div class="border-top row">
                                <div class="card-body d-flex justify-content-end">
                                    <button type="button" class="btn btn-danger mr-2" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">{{ $updateChildSubCategoryMode ? 'Update' : 'Save' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.addEventListener('showEditChildSubCategoryModal', event => {
            $('#addChildSubCategoryModal').modal('show');
        });
        window.addEventListener('showEditCategoryModal', event => {
            $('#addCategoryModal').modal('show');
        });
        window.addEventListener('showEditSubCategoryModal', event => {
            $('#addSubCategoryModal').modal('show');
        });
    });
</script>