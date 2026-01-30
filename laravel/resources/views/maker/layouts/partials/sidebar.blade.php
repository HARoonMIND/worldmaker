<?php
$employeeController = new \App\Http\Controllers\Maker\StudentController();
$currentEmployee = Auth::guard('employee')->user();
if (strpos(Request::url(), '/hr/employee/performance') !== false) {

}

?>
<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li class="header">worldmakers.in</li>
            <li <?php if (strpos(Request::url(), '/hr/student/dashboard') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/dashboard') }}">
                    <span>My Profile</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/hr/employee/performance') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/performance') }}">
                    <span>Performance evaluation</span>
                </a>
            </li>
            @if($currentEmployee->is_manager == 1 && $currentEmployee->assign_cop_obj == 1)
                <li <?php if (strpos(Request::url(), '/hr/student/corporate-objectives') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url( '/hr/student/corporate-objectives') }}">
                        <span>Corporate Objectives</span>

                    </a>
                </li>
            @endif
            <li <?php if (strpos(Request::url(), '/hr/student/objective') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/objective') }}">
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
                    <span>Performance Snapshot</span>
                </a>
            </li>
            @if($employeeController->canAllowSurvey($currentEmployee))
                <li <?php if (strpos(Request::url(), '/hr/student/viewSurvey') !== false): ?> class="active" <?php endif; ?> >
                    <a href="{{ url('/hr/student/viewSurvey') }}">
                        <span>Survey</span>
                    </a>
                </li>
            @endif
            <li <?php if (strpos(Request::url(), '/hr/student/evaluation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/evaluation') }}">
                    <span>Final Results</span>
                </a>
            </li>
            @if($currentEmployee->is_manager)
                <li <?php if (strpos(Request::url(), '/hr/student/assignedEmployees') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/hr/student/assignedEmployees') }}">
                        <span>Assigned Students</span>
                    </a>
                </li>
            @endif
            <li <?php if (strpos(Request::url(), '/hr/student/observation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/observation') }}">
                    <span>Observation</span>
                </a>
            </li>


            <li <?php if (strpos(Request::url(), '/hr/student/changePassword') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/changePassword') }}">
                    <span>Change Password</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
