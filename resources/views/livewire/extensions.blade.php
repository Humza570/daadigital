<div>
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
                                        <th scope="col">SubCategory</th>
                                        <th scope="col">Extensions</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($extensions)
                                        @foreach($extensions as $extension)
                                        <tr>
                                            <td>{{ $extension->parent_sub_category }}</td>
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
                        <h4 class="modal-title">{{ $updateExtensionMode ? 'Update Subcategory' : 'Add Subcategory' }}
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <!-- Modal body -->
                    <div class="modal-body">
                        <form method="POST" class="form-horizontal"
                            @if ($updateExtensionMode) wire:submit.prevent='updateSubCategory()' @else wire:submit.prevent='saveExtension()' @endif>
                            @if ($updateExtensionMode)
                                <input type="hidden" wire:model='selected_subcategory_id'>
                            @endif
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="subcategory_name"
                                            class="text-right control-label col-form-label">Parent Category Type</label>
                                        <select class="form-control" name="subcategory_name" id="subcategory_name"
                                            wire:model='subcategory_name'>
                                            @if (!$updateExtensionMode)
                                                <option value="">No Selected</option>
                                            @endif
                                            @foreach (\App\Models\SubCategory::all() as $subcategory)
                                                <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('subcategory_name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="extensions"
                                            class="text-right control-label col-form-label">Subcategory Name</label>
                                            <textarea id="extensions" class="form-control" wire:model='extensions' rows="5" cols="12"></textarea>
                                        <span class="text-danger">
                                            @error('extensions')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="border-top row">
                                <div class="card-body d-flex justify-content-end">
                                    <button type="button" class="btn btn-danger mr-2"
                                        data-dismiss="modal">Close</button>
                                    <button type="submit"
                                        class="btn btn-primary">{{ $updateExtensionMode ? 'Update' : 'Save' }}</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
