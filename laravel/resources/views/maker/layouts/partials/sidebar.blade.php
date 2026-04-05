<?php
$employeeController = new \App\Http\Controllers\Maker\StudentController();
$currentEmployee = Auth::guard('employee')->user();

// Try different guards to get the user
$user = null;
if (Auth::guard('student')->check()) {
    $user = Auth::guard('student')->user();
} elseif (Auth::guard('employee')->check()) {
    $user = Auth::guard('employee')->user();
} elseif (Auth::check()) {
    $user = Auth::user();
}

if (strpos(Request::url(), '/hr/employee/performance') !== false) {

}

?>
<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li <?php if (strpos(Request::url(), '/dashboard') !== false || strpos(Request::url(), '/supplier-dashboard') !== false || strpos(Request::url(), '/company-dashboard') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ $user && $user->type == 'supplier' ? url('/supplier-dashboard') : ($user && $user->type == 'company' ? url('/company-dashboard') : url('/dashboard')) }}">
                    <i class="fa fa-user"></i>
                    <span>My Profile {{ $user ? ' - ' . $user->name : '' }}</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/hr/employee/performance') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/performance') }}">
                    <i class="fa fa-chart-line"></i>
                    <span>Performance evaluation</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/hr/student/objective') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/objective') }}">
                    <i class="fa fa-target"></i>
                    <span>Set Objectives</span>
                </a>
            </li>

            <li>
                <a href="{{ route('students.index') }}">
                    <i class="fa fa-users"></i> <span>Students</span>
                </a>
            </li>

            <li <?php if (strpos(Request::url(), '/hr/student/snapshot') !== false): ?> class="active" <?php endif; ?> >
                <a href="{{ url('/hr/student/snapshot') }}">
                    <i class="fa fa-camera"></i>
                    <span>Performance Snapshot</span>
                </a>
            </li>
            @if($employeeController->canAllowSurvey($currentEmployee))
                <li <?php if (strpos(Request::url(), '/hr/student/viewSurvey') !== false): ?> class="active" <?php endif; ?> >
                    <a href="{{ url('/hr/student/viewSurvey') }}">
                        <i class="fa fa-poll"></i>
                        <span>Survey</span>
                    </a>
                </li>
            @endif
            <li <?php if (strpos(Request::url(), '/hr/student/evaluation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/evaluation') }}">
                    <i class="fa fa-clipboard-check"></i>
                    <span>Final Results</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/hr/student/observation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/observation') }}">
                    <i class="fa fa-eye"></i>
                    <span>Observation</span>
                </a>
            </li>

            {{-- Job Options for Supplier and Company Users --}}
            @if($user && ($user->type == 'supplier' || $user->type == 'company'))
                <li class="header">JOBS</li>
                <li <?php if (strpos(Request::url(), '/jobs') !== false && strpos(Request::url(), '/my-jobs') === false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/jobs') }}">
                        <i class="fa fa-briefcase"></i>
                        <span>Browse Jobs</span>
                    </a>
                </li>
                <li <?php if (strpos(Request::url(), '/post-job') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/post-job') }}">
                        <i class="fa fa-plus-circle"></i>
                        <span>Post Job</span>
                    </a>
                </li>
                <li <?php if (strpos(Request::url(), '/my-jobs') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/my-jobs') }}">
                        <i class="fa fa-list"></i>
                        <span>My Jobs</span>
                    </a>
                </li>
            @endif

            <li <?php if (strpos(Request::url(), '/hr/student/changePassword') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/changePassword') }}">
                    <i class="fa fa-key"></i>
                    <span>Change Password</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
