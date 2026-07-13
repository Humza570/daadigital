<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center ">
                            <h4 class="card-title">Extension</h4>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#add_extension">Add Extension</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Child SubCategory</th>
                                        <th scope="col">SubCategory</th>
                                        <th scope="col">Parent Category</th>
                                        <th scope="col">Files Included</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($extensions)
                                    @foreach($extensions as $extension)
                                    <tr>
                                        <td>@if( $extension->childsubcategory){{ $extension->childsubcategory->child_subcategory_name }}@endif</td>
                                        <td>{{ $extension->subcategory->subcategory_name }}</td>
                                        <td>{{ $extension->subcategory->parentcategory->category_name }}</td>
                                        <td>{{ $extension->extensions }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="#" class="btn btn-sm btn-primary mx-1" wire:click.prevent='editextension({{ $extension->id }})'>Edit</a>
                                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="3">No extensions found.</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div wire:ignore.self class="modal" id="add_extension">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $updateExtensionMode ? 'Update Extension' : 'Add Extension' }}</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <form method="POST" class="form-horizontal" @if ($updateExtensionMode) wire:submit.prevent='updateSubCategory()' @else wire:submit.prevent='saveExtension()' @endif>
                            @if ($updateExtensionMode)
                            <input type="hidden" wire:model='selected_subcategory_id'>
                            @endif
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="parent_category" class="text-right control-label col-form-label">Parent Category</label>
                                        <select class="form-control" name="parent_category" id="parent_category" wire:model='selectedParentCategory'>
                                            <option value="">Select Parent Category</option>
                                            @foreach ($parentCategories as $parentCategory)
                                            <option value="{{ $parentCategory->id }}">{{ $parentCategory->category_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('selectedParentCategory')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="parent_sub_category" class="text-right control-label col-form-label">Subcategory</label>
                                        <select class="form-control" name="parent_sub_category" id="parent_sub_category" wire:model='parent_sub_category'>
                                            <option value="">Select Subcategory</option>
                                            @foreach ($subCategories as $subcategory)
                                            <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('parent_sub_category')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="child_sub_category" class="text-right control-label col-form-label">Child Subcategory</label>
                                        <select class="form-control" name="child_sub_category" id="child_sub_category" wire:model='child_sub_category'>
                                            <option value="">Select Child Subcategory</option>
                                            @foreach ($childSubCategories as $childsubcategory)
                                            <option value="{{ $childsubcategory->id }}">{{ $childsubcategory->child_subcategory_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('child_sub_category')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="compatiblebrowser" class="text-right control-label col-form-label">Compatible Browser</label>
                                        <textarea id="compatiblebrowser" class="form-control" wire:model='compatiblebrowser' rows="5" cols="12"></textarea>
                                        <span class="text-danger">
                                            @error('compatiblebrowser')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="compatiblewith" class="text-right control-label col-form-label">Compatible With</label>
                                        <textarea id="compatiblewith" class="form-control" wire:model='compatiblewith' rows="5" cols="12"></textarea>
                                        <span class="text-danger">
                                            @error('compatiblewith')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="allextensions" class="text-right control-label col-form-label">Files Included</label>
                                        <textarea id="allextensions" class="form-control" wire:model='allextensions' rows="5" cols="12"></textarea>
                                        <span class="text-danger">
                                            @error('allextensions')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="software" class="text-right control-label col-form-label">Software Version</label>
                                        <textarea id="software" class="form-control" wire:model='software' rows="5" cols="12"></textarea>
                                        <span class="text-danger">
                                            @error('software')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="framework" class="text-right control-label col-form-label">Framework</label>
                                        <textarea id="framework" class="form-control" wire:model='framework' rows="5" cols="12"></textarea>
                                        <span class="text-danger">
                                            @error('framework')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="border-top row">
                                <div class="card-body d-flex justify-content-end">
                                    <button type="button" class="btn btn-danger mr-2" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">{{ $updateExtensionMode ? 'Update' : 'Save' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>