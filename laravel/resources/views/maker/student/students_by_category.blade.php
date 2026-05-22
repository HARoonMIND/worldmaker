@extends("layouts.app")

@section('title', ($category ?? 'Students') . ' - WorldMakers.in')

@section("content")
<div class="student-category-page">
    <!-- Profile Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="profile-header">
                <h3>{{ $category ?? 'Students' }}</h3>
                <p class="text-muted">Students in {{ $category ?? 'this category' }}</p>
            </div>
        </div>
    </div>

    <!-- Students Grid/List View -->
    @if($students->count() > 0)
        <div class="student-search-row">
            <div class="student-search-box">
                <input type="text" id="searchInput" placeholder="Search by name, email, or city...">
                <button type="button" onclick="searchStudents()"><i class="fa fa-search"></i></button>
            </div>
            <div class="view-toggle">
                <button type="button" class="btn-view active" onclick="toggleView('grid')" id="gridViewBtn">
                    <i class="fa fa-th"></i>
                </button>
                <button type="button" class="btn-view" onclick="toggleView('list')" id="listViewBtn">
                    <i class="fa fa-list"></i>
                </button>
            </div>
        </div>

        <!-- Grid View -->
        <div class="students-grid" id="gridView">
            @foreach($students as $student)
                <div class="student-card" data-name="{{ strtolower($student['name'] ?? '') }}" data-email="{{ strtolower($student['email'] ?? '') }}" data-city="{{ strtolower($student['city'] ?? '') }}">
                    <div class="student-icon-box">
                        @if($student['photo'])
                            <img src="{{ asset($student['photo']) }}" 
                                 onerror="this.src='{{ asset('la-assets/img/default-avatar.png') }}'"
                                 alt="{{ $student['name'] ?? 'Student' }}"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                        @else
                            <i class="fa fa-user"></i>
                        @endif
                    </div>
                    <div class="student-card-content">
                        <h4 class="student-name">{{ $student['name'] ?? 'N/A' }}</h4>
                        <div class="student-info">
                            <p class="student-email">
                                <i class="fa fa-envelope"></i>{{ $student['email'] ?? 'N/A' }}
                            </p>
                            <p class="student-phone">
                                <i class="fa fa-phone"></i>{{ $student['mobile'] ?? 'N/A' }}
                            </p>
                            <p class="student-course">
                                <i class="fa fa-graduation-cap"></i>{{ $student['course'] ?? 'N/A' }}
                            </p>
                            <p class="student-city">
                                <i class="fa fa-map-marker"></i>{{ $student['city'] ?? 'N/A' }}
                            </p>
                        </div>
                        <button type="button" class="btn btn-view-profile" onclick="viewStudentDetails({{ $student['id'] ?? 0 }})">
                            View Profile
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- List View -->
        <div class="students-list" id="listView" style="display: none;">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>City</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr data-name="{{ strtolower($student['name'] ?? '') }}" data-email="{{ strtolower($student['email'] ?? '') }}" data-city="{{ strtolower($student['city'] ?? '') }}">
                                <td>
                                    @if($student['photo'])
                                        <img src="{{ asset($student['photo']) }}" 
                                             onerror="this.src='{{ asset('la-assets/img/default-avatar.png') }}'"
                                             alt="{{ $student['name'] ?? 'Student' }}"
                                             style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                                    @else
                                        <i class="fa fa-user fa-2x text-muted"></i>
                                    @endif
                                </td>
                                <td>{{ $student['name'] ?? 'N/A' }}</td>
                                <td>{{ $student['email'] ?? 'N/A' }}</td>
                                <td>{{ $student['mobile'] ?? 'N/A' }}</td>
                                <td>{{ $student['course'] ?? 'N/A' }}</td>
                                <td>{{ $student['city'] ?? 'N/A' }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" onclick="viewStudentDetails({{ $student['id'] ?? 0 }})">
                                        <i class="fa fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> No students found in this category.
        </div>
    @endif

    <div class="back-button-container">
        <a href="{{ url('/admin/students') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
    </div>
</div>
@endsection

@section('styles')
<style>
.student-category-page {
    padding: 20px;
}

.profile-header {
    text-align: center;
    margin-bottom: 30px;
}

.profile-header h3 {
    color: #3c8dbc;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 5px;
}

.profile-header p {
    color: #6c757d;
    font-size: 16px;
}

.student-search-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 20px;
}

.student-search-box {
    display: flex;
    flex: 1;
    max-width: 400px;
}

.student-search-box input {
    flex: 1;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px 0 0 5px;
    outline: none;
}

.student-search-box button {
    background: #3c8dbc;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 0 5px 5px 0;
    cursor: pointer;
}

.view-toggle {
    display: flex;
    gap: 5px;
}

.btn-view {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    padding: 8px 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-view.active,
.btn-view:hover {
    background: #3c8dbc;
    color: white;
    border-color: #3c8dbc;
}

/* Grid View Styles */
.students-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.student-card {
    background: white;
    border: 1px solid #eef2f5;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
}

.student-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.student-icon-box {
    width: 80px;
    height: 80px;
    margin: 0 auto 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.student-icon-box i {
    font-size: 32px;
    color: white;
}

.student-name {
    font-size: 18px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
}

.student-info p {
    margin: 5px 0;
    font-size: 14px;
    color: #6c757d;
}

.student-info i {
    width: 20px;
    color: #3c8dbc;
}

.btn-view-profile {
    background: #3c8dbc;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
    transition: all 0.3s ease;
}

.btn-view-profile:hover {
    background: #2c3e50;
}

/* List View Styles */
.students-list {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.table {
    margin-bottom: 0;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
}

.back-button-container {
    text-align: center;
    margin-top: 40px;
}

.btn-default {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #6c757d;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-default:hover {
    background: #e9ecef;
    color: #495057;
    text-decoration: none;
}

@media (max-width: 768px) {
    .student-search-row {
        flex-direction: column;
    }
    
    .student-search-box {
        max-width: 100%;
    }
    
    .students-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('scripts')
<script>
function toggleView(viewType) {
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    const gridBtn = document.getElementById('gridViewBtn');
    const listBtn = document.getElementById('listViewBtn');
    
    if (viewType === 'grid') {
        gridView.style.display = 'grid';
        listView.style.display = 'none';
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
    } else {
        gridView.style.display = 'none';
        listView.style.display = 'block';
        gridBtn.classList.remove('active');
        listBtn.classList.add('active');
    }
}

function searchStudents() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const studentCards = document.querySelectorAll('.student-card');
    const studentRows = document.querySelectorAll('#listView tbody tr');
    
    // Filter grid view
    studentCards.forEach(card => {
        const name = card.dataset.name;
        const email = card.dataset.email;
        const city = card.dataset.city;
        
        if (name.includes(searchTerm) || email.includes(searchTerm) || city.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Filter list view
    studentRows.forEach(row => {
        const name = row.dataset.name;
        const email = row.dataset.email;
        const city = row.dataset.city;
        
        if (name.includes(searchTerm) || email.includes(searchTerm) || city.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function viewStudentDetails(studentId) {
    // You can implement this to show student details in a modal or redirect to profile
    console.log('View student details for ID:', studentId);
    // For now, just show an alert
    alert('Student profile view will be implemented here. Student ID: ' + studentId);
}

// Real-time search
document.getElementById('searchInput').addEventListener('input', searchStudents);
</script>
@endsection
