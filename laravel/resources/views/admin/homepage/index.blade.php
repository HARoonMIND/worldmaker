@extends('layouts.app')

@section('title', 'Homepage Management')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Homepage Content Management</h4>
                    </div>
                    <div class="card-body">

                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs" id="homepageTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="content-tab" data-toggle="tab" href="#content"
                                        role="tab">General Content
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="categories-tab" data-toggle="tab" href="#categories"
                                        role="tab">Categories
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="stats-tab" data-toggle="tab" href="#stats" role="tab">
                                    Statistics
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="homepageTabsContent">

                            <!-- General Content Tab -->
                            <div class="tab-pane fade show active" id="content" role="tabpanel">
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#addContentModal">
                                        <i class="fa fa-plus"></i> Add Content
                                    </button>
                                </div>

                                <div class="table-responsive mt-3">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>Section</th>
                                            <th>Key</th>
                                            <th>Value</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($contents as $content)
                                            <tr>
                                                <td>{{ $content->section_name }}</td>
                                                <td>{{ $content->content_key }}</td>
                                                <td>{{ str_limit($content->content_value, 50) }}</td>
                                                <td><span class="badge bg-info">{{ $content->content_type }}</span></td>
                                                <td>
                                                    @if($content->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning"
                                                            onclick="editContent({{ $content->id }})">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.homepage.content.delete', $content->id) }}"
                                                          method="POST" style="display: inline;">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure?')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Categories Tab -->
                            <div class="tab-pane fade" id="categories" role="tabpanel">
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#addCategoryModal">
                                        <i class="fa fa-plus"></i> Add Category
                                    </button>
                                </div>

                                <div class="table-responsive mt-3">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Icon</th>
                                            <th>Color</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($categories as $category)
                                            <tr>
                                                <td>{{ $category->title }}</td>
                                                <td>{{ str_limit($category->description, 50) }}</td>
                                                <td><i class="{{ $category->icon_class }}"></i></td>
                                                <td>
                                                    <span style="display: inline-block; width: 20px; height: 20px; background-color: {{ $category->color }};"></span> {{ $category->color }}
                                                </td>
                                                <td>
                                                    @if($category->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning"
                                                            onclick="editCategory({{ $category->id }})">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.homepage.category.delete', $category->id) }}"
                                                          method="POST" style="display: inline;">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure?')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Stats Tab -->
                            <div class="tab-pane fade" id="stats" role="tabpanel">
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#addStatModal">
                                        <i class="fa fa-plus"></i> Add Stat
                                    </button>
                                </div>

                                <div class="table-responsive mt-3">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Number</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($stats as $stat)
                                            <tr>
                                                <td>{{ $stat->title }}</td>
                                                <td>{{ $stat->number }}</td>
                                                <td>{{ $stat->description }}</td>
                                                <td>
                                                    @if($stat->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning"
                                                            onclick="editStat({{ $stat->id }})">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.homepage.stat.delete', $stat->id) }}"
                                                          method="POST" style="display: inline;">
                                                        {{ csrf_field() }}
                                                        {{ method_field('DELETE') }}
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure?')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Content Modal -->
    <div class="modal fade" id="addContentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Content</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.homepage.content.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Section Name</label>
                            <select name="section_name" class="form-control" required>
                                <option value="">Select Section</option>
                                <option value="hero">Hero Section</option>
                                <option value="category">Category Section</option>
                                <option value="featured_jobs">Featured Jobs Section</option>
                                <option value="contact">Contact Information</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content Key</label>
                            <input type="text" name="content_key" class="form-control" required>
                            <small class="text-muted">e.g., main_title, subtitle, search_button</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content Value</label>
                            <textarea name="content_value" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content Type</label>
                            <select name="content_type" class="form-control" required>
                                <option value="text">Text</option>
                                <option value="number">Number</option>
                                <option value="html">HTML</option>
                                <option value="boolean">Boolean</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Category</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.homepage.category.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Icon Class</label>
                            <input type="text" name="icon_class" class="form-control" required
                                   placeholder="e.g., fas fa-building">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control" required value="#3498db">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Link URL</label>
                            <input type="text" name="link_url" class="form-control"
                                   placeholder="e.g., /jobs/contractors">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Stat Modal -->
    <div class="modal fade" id="addStatModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Stat</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('admin.homepage.stat.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required
                                   placeholder="e.g., Jobs Posted">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Number</label>
                            <input type="text" name="number" class="form-control" required placeholder="e.g., 5000+">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Icon Class</label>
                            <input type="text" name="icon_class" class="form-control"
                                   placeholder="e.g., fas fa-briefcase">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function editContent(id) {
            // Implement edit functionality
            console.log('Edit content:', id);
        }

        function editCategory(id) {
            // Implement edit functionality
            console.log('Edit category:', id);
        }

        function editStat(id) {
            // Implement edit functionality
            console.log('Edit stat:', id);
        }
    </script>
@endsection
