@extends('layouts.app')

@section('title', 'Manage Sliders - Admin')

@push('styles')
<style>
    .slider-item {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: move;
        transition: all 0.3s ease;
    }
    
    .slider-item:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .slider-item.dragging {
        opacity: 0.5;
        transform: rotate(2deg);
    }
    
    .slider-image {
        width: 200px;
        height: 100px;
        object-fit: cover;
        border-radius: 4px;
    }
    
    .slider-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-active {
        background: #d4edda;
        color: #155724;
    }
    
    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }
    
    .sortable-ghost {
        opacity: 0.4;
        background: #f0f0f0;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Manage Sliders</h3>
                    <a href="{{ route('sliders.create') }}" class="btn btn-primary btn-sm pull-right">
                        <i class="fa fa-plus"></i> Add New Slider
                    </a>
                </div>
                <div class="box-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fa fa-check"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    @if($sliders->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa fa-image fa-3x text-muted mb-3"></i>
                            <h4>No slider images found</h4>
                            <p class="text-muted">Click "Add New Slider" to create your first slider image.</p>
                            <a href="{{ route('sliders.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add New Slider
                            </a>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> Drag and drop slider items to reorder them.
                        </div>
                        
                        <div id="sortable-container">
                            @foreach($sliders as $slider)
                                <div class="slider-item" data-id="{{ $slider->id }}">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <img src="{{ asset('storage/' . $slider->image_path) }}" 
                                                 alt="{{ $slider->title }}" 
                                                 class="slider-image">
                                        </div>
                                        <div class="col-md-6">
                                            <h5>{{ $slider->title }}</h5>
                                            <p class="text-muted mb-1">{{ Str::limit($slider->description, 100) }}</p>
                                            @if($slider->link_url)
                                                <small class="text-info">
                                                    <i class="fa fa-link"></i> {{ $slider->link_url }}
                                                </small>
                                            @endif
                                        </div>
                                        <div class="col-md-4">
                                            <div class="slider-actions justify-content-end">
                                                <span class="status-badge {{ $slider->is_active ? 'status-active' : 'status-inactive' }}">
                                                    {{ $slider->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                                
                                                <button type="button" 
                                                        class="btn btn-sm btn-warning toggle-status"
                                                        data-id="{{ $slider->id }}"
                                                        title="{{ $slider->is_active ? 'Disable' : 'Enable' }}">
                                                    <i class="fa fa-{{ $slider->is_active ? 'eye-slash' : 'eye' }}"></i>
                                                </button>
                                                
                                                <a href="{{ route('sliders.edit', $slider->id) }}" 
                                                   class="btn btn-sm btn-info"
                                                   title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger delete-slider"
                                                        data-id="{{ $slider->id }}"
                                                        title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                
                                                <i class="fa fa-bars text-muted ml-2" style="cursor: move;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sortable
    const sortableContainer = document.getElementById('sortable-container');
    if (sortableContainer) {
        new Sortable(sortableContainer, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'dragging',
            onEnd: function(evt) {
                const order = Array.from(sortableContainer.children).map(item => item.dataset.id);
                
                fetch('/admin/sliders/update-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ order: order })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success';
                        alert.innerHTML = '<i class="fa fa-check"></i> Slider order updated successfully.';
                        document.querySelector('.box-body').insertBefore(alert, document.querySelector('.box-body').firstChild);
                        
                        setTimeout(() => alert.remove(), 3000);
                    }
                })
                .catch(error => {
                    console.error('Error updating order:', error);
                });
            }
        });
    }
    
    // Toggle status
    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            
            fetch(`/admin/sliders/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error toggling status:', error);
            });
        });
    });
    
    // Delete slider
    document.querySelectorAll('.delete-slider').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this slider image?')) {
                const id = this.dataset.id;
                
                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/sliders/${id}`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush
