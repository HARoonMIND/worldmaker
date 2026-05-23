@extends("maker.layouts.app")

@section('contentheader_title', ($category ?? 'Students'))

@push('styles')
<style>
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
    color: #777;
    font-size: 16px;
}
.student-search-row {
    margin-bottom: 20px;
}
.student-search-box {
    display: table;
    width: 100%;
    max-width: 400px;
}
.student-search-box input {
    display: table-cell;
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-right: none;
    border-radius: 4px 0 0 4px;
    outline: none;
    font-size: 14px;
}
.student-search-box button {
    display: table-cell;
    background: #3c8dbc;
    color: white;
    border: 1px solid #3c8dbc;
    padding: 8px 14px;
    border-radius: 0 4px 4px 0;
    cursor: pointer;
    white-space: nowrap;
    width: 1%;
}
.view-toggle .btn-view {
    background: #f5f5f5;
    border: 1px solid #ddd;
    padding: 7px 12px;
    cursor: pointer;
    color: #555;
    border-radius: 0;
}
.view-toggle .btn-view:first-child {
    border-radius: 4px 0 0 4px;
}
.view-toggle .btn-view:last-child {
    border-radius: 0 4px 4px 0;
    margin-left: -1px;
}
.view-toggle .btn-view.active,
.view-toggle .btn-view:hover {
    background: #3c8dbc;
    color: white;
    border-color: #3c8dbc;
    z-index: 1;
    position: relative;
}
/* Student Card */
.student-card {
    background: #fff;
    border: 1px solid #eef2f5;
    border-radius: 8px;
    padding: 20px 15px;
    text-align: center;
    margin-bottom: 20px;
    transition: box-shadow 0.2s ease, transform 0.2s ease;
}
.student-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.student-icon-box {
    width: 80px;
    height: 80px;
    margin: 0 auto 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    overflow: hidden;
}
.student-icon-box i {
    font-size: 32px;
    color: white;
}
.student-icon-box img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
}
.student-name {
    font-size: 16px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.student-info p {
    margin: 4px 0;
    font-size: 13px;
    color: #777;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.student-info i {
    width: 16px;
    color: #3c8dbc;
    margin-right: 4px;
}
.btn-view-profile {
    background: #3c8dbc;
    color: white !important;
    border: none;
    padding: 7px 18px;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 12px;
    display: inline-block;
    font-size: 13px;
    transition: background 0.2s ease;
}
.btn-view-profile:hover {
    background: #2c3e50;
    color: white !important;
    text-decoration: none;
}
/* List View */
.students-list {
    background: white;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}
.students-list .table th {
    background: #f5f5f5;
    font-weight: 600;
    color: #2c3e50;
}
.back-button-container {
    text-align: center;
    margin-top: 30px;
    margin-bottom: 10px;
}
</style>
@endpush

@section("main-content")
<div class="student-category-page" style="padding: 10px 5px;">

    <div class="row">
        <div class="col-md-12">
            <div class="profile-header">
                <h3>{{ $category ?? 'Students' }}</h3>
                <p>Students in {{ $category ?? 'this category' }}</p>
            </div>
        </div>
    </div>

    @if($students->count() > 0)

        <div class="row student-search-row">
            <div class="col-sm-6 col-md-5">
                <div class="student-search-box">
                    <input type="text" id="searchInput" placeholder="Search by name, email, or city...">
                    <button type="button" onclick="searchStudents()"><i class="fa fa-search"></i></button>
                </div>
            </div>
            <div class="col-sm-6 col-md-7 text-right">
                <div class="view-toggle" style="display:inline-block;">
                    <button type="button" class="btn-view active" onclick="toggleView('grid')" id="gridViewBtn" title="Grid View">
                        <i class="fa fa-th"></i>
                    </button>
                    <button type="button" class="btn-view" onclick="toggleView('list')" id="listViewBtn" title="List View">
                        <i class="fa fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Grid View -->
        <div id="gridView">
            <div class="row" id="gridContainer">
                @foreach($students as $student)
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 student-col"
                         data-name="{{ strtolower($student['name'] ?? '') }}"
                         data-email="{{ strtolower($student['email'] ?? '') }}"
                         data-city="{{ strtolower($student['city'] ?? '') }}">
                        <div class="student-card">
                            <div class="student-icon-box">
                                @if($student['photo'])
                                    <img src="{{ asset($student['photo']) }}"
                                         onerror="this.src='{{ asset('la-assets/img/default-avatar.png') }}'"
                                         alt="{{ $student['name'] ?? 'Student' }}">
                                @else
                                    <i class="fa fa-user"></i>
                                @endif
                            </div>
                            <h4 class="student-name" title="{{ $student['name'] ?? 'N/A' }}">{{ $student['name'] ?? 'N/A' }}</h4>
                            <div class="student-info">
                                <p title="{{ $student['email'] ?? '' }}">
                                    <i class="fa fa-envelope"></i>{{ $student['email'] ?? 'N/A' }}
                                </p>
                                <p>
                                    <i class="fa fa-phone"></i>{{ $student['mobile'] ?? 'N/A' }}
                                </p>
                                <p>
                                    <i class="fa fa-graduation-cap"></i>{{ $student['course'] ?? 'N/A' }}
                                </p>
                                <p>
                                    <i class="fa fa-map-marker"></i>{{ $student['city'] ?? 'N/A' }}
                                </p>
                            </div>
                            <button type="button" class="btn-view-profile" onclick="viewStudentDetails({{ $student['id'] ?? 0 }})">
                                View Profile
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- List View -->
        <div id="listView" style="display: none;">
            <div class="students-list">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="width:50px;">Photo</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Course</th>
                                <th>City</th>
                                <th style="width:80px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr class="student-row"
                                    data-name="{{ strtolower($student['name'] ?? '') }}"
                                    data-email="{{ strtolower($student['email'] ?? '') }}"
                                    data-city="{{ strtolower($student['city'] ?? '') }}">
                                    <td>
                                        @if($student['photo'])
                                            <img src="{{ asset($student['photo']) }}"
                                                 onerror="this.src='{{ asset('la-assets/img/default-avatar.png') }}'"
                                                 alt="{{ $student['name'] ?? 'Student' }}"
                                                 style="width:38px;height:38px;object-fit:cover;border-radius:50%;">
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
                                        <button type="button" class="btn btn-xs btn-info" onclick="viewStudentDetails({{ $student['id'] ?? 0 }})">
                                            <i class="fa fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    @else
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No students found in this category.
                </div>
            </div>
        </div>
    @endif

    <div class="back-button-container">
        <a href="{{ url('/admin/students') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
    </div>

</div>
@endsection

@push('scripts')
<script>
function toggleView(viewType) {
    var gridView = document.getElementById('gridView');
    var listView = document.getElementById('listView');
    var gridBtn  = document.getElementById('gridViewBtn');
    var listBtn  = document.getElementById('listViewBtn');

    if (viewType === 'grid') {
        gridView.style.display = '';
        listView.style.display = 'none';
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
    } else {
        gridView.style.display = 'none';
        listView.style.display = '';
        gridBtn.classList.remove('active');
        listBtn.classList.add('active');
    }
}

function searchStudents() {
    var searchTerm = document.getElementById('searchInput').value.toLowerCase();

    var cols = document.querySelectorAll('.student-col');
    cols.forEach(function(col) {
        var name  = col.dataset.name  || '';
        var email = col.dataset.email || '';
        var city  = col.dataset.city  || '';
        col.style.display = (name.includes(searchTerm) || email.includes(searchTerm) || city.includes(searchTerm)) ? '' : 'none';
    });

    var rows = document.querySelectorAll('.student-row');
    rows.forEach(function(row) {
        var name  = row.dataset.name  || '';
        var email = row.dataset.email || '';
        var city  = row.dataset.city  || '';
        row.style.display = (name.includes(searchTerm) || email.includes(searchTerm) || city.includes(searchTerm)) ? '' : 'none';
    });
}

function viewStudentDetails(studentId) {
    window.location.href = '/admin/students/' + studentId + '/show';
}

document.getElementById('searchInput').addEventListener('input', searchStudents);
</script>
@endpush
