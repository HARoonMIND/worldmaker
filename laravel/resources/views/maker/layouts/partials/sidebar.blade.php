<?php
$employeeController = new \App\Http\Controllers\Maker\StudentController();
$currentEmployee = Auth::guard('employee')->user();
if (strpos(Request::url(), '/hr/employee/performance') !== false) {

}

?>
<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li <?php if (strpos(Request::url(), '/hr/student/dashboard') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/dashboard') }}">
                    <i class="fa fa-user"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/hr/employee/performance') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/performance') }}">
                    <i class="fa fa-chart-line"></i>
                    <span>Performance evaluation</span>
                </a>
            </li>
            @if($currentEmployee->is_manager == 1 && $currentEmployee->assign_cop_obj == 1)
                <li <?php if (strpos(Request::url(), '/hr/student/corporate-objectives') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url( '/hr/student/corporate-objectives') }}">
                        <i class="fa fa-bullseye"></i>
                        <span>Corporate Objectives</span>

                    </a>
                </li>
            @endif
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
            @if($currentEmployee->is_manager)
                <li <?php if (strpos(Request::url(), '/hr/student/assignedEmployees') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/hr/student/assignedEmployees') }}">
                        <i class="fa fa-user-tie"></i>
                        <span>Assigned Students</span>
                    </a>
                </li>
            @endif
            <li <?php if (strpos(Request::url(), '/hr/student/observation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/observation') }}">
                    <i class="fa fa-eye"></i>
                    <span>Observation</span>
                </a>
            </li>


            <li <?php if (strpos(Request::url(), '/hr/student/changePassword') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/student/changePassword') }}">
                    <i class="fa fa-key"></i>
                    <span>Change Password</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
