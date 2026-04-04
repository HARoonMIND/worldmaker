<?php
$employeeController = new \App\Http\Controllers\Maker\EmployeeController();
$currentEmployee = Auth::guard('employee')->user();
if (strpos(Request::url(), '/hr/employee/performance') !== false) {

}

?>
<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu">
            <li <?php if (strpos(Request::url(), '/dashboard') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/dashboard') }}">
                    <i class="fa fa-user"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/companies') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/companies') }}">
                    <i class="fa fa-building"></i>
                    <span>Companies</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/suppliers') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/suppliers') }}">
                    <i class="fa fa-industry"></i>
                    <span>Suppliers</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/subscription') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/subscription/plans') }}">
                    <i class="fa fa-credit-card"></i>
                    <span>Subscription Plans</span>
                </a>
            </li>
            <!-- <li <?php if (strpos(Request::url(), '/hr/employee/performance') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/performance') }}">
                    <span>Performance evaluation</span>
                </a>
            </li> -->
           {{-- @if($currentEmployee->is_manager == 1 && $currentEmployee->assign_cop_obj == 1)
                <li <?php if (strpos(Request::url(), '/hr/employee/corporate-objectives') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url( '/hr/employee/corporate-objectives') }}">
                        <span>Corporate Objectives</span>

                    </a>
                </li>
            @endif--}}
            <!-- <li <?php if (strpos(Request::url(), '/hr/employee/objective') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/objective') }}">
                    <span>Set Objectives</span>
                </a>
            </li> -->

            <!-- <li <?php if (strpos(Request::url(), '/hr/employee/snapshot') !== false): ?> class="active" <?php endif; ?> >
                <a href="{{ url('/hr/employee/snapshot') }}">
                    <span>Performance Snapshot</span>
                </a>
            </li> -->
            <!-- @if($employeeController->canAllowSurvey($currentEmployee))
                <li <?php if (strpos(Request::url(), '/hr/employee/viewSurvey') !== false): ?> class="active" <?php endif; ?> >
                    <a href="{{ url('/hr/employee/viewSurvey') }}">
                        <span>Survey</span>
                    </a>
                </li>

            @endif -->
            <!-- <li <?php if (strpos(Request::url(), '/hr/employee/evaluation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/evaluation') }}">
                    <span>Final Results</span>
                </a>
            </li> -->
           {{-- @if($currentEmployee->is_manager)
                <li <?php if (strpos(Request::url(), '/hr/employee/assignedEmployees') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/hr/employee/assignedEmployees') }}">
                        <span>Assigned employees</span>
                    </a>
                </li>
            @endif--}}
            <!-- <li <?php if (strpos(Request::url(), '/hr/employee/observation') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/observation') }}">
                    <span>Observation</span>
                </a>
            </li> -->


            <li <?php if (strpos(Request::url(), '/hr/employee/changePassword') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/changePassword') }}">
                    <i class="fa fa-key"></i>
                    <span>Change Password</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
