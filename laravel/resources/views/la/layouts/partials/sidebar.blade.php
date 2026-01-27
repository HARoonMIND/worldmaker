<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <span class="close-btn"><i class="fa fa-times"></i></span>
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <?php
        $currentRoute = strtolower(Route::getCurrentRoute()->getPath());
        $currentUser = Auth::user();
        $allowedResource = $currentUser->allowed_resource;
        ?>
                <!-- Sidebar Menu -->
        <ul class="sidebar-menu">
            <li class="header">worldmakers.in</li>
            <!-- Optionally, you can add icons to the links -->
            <!-- HR Management Menues Start -->
            @if(count($allowedResource) == 9)
                <li <?php if (strpos(Request::url(),'/hr/admin/employees') !== false):?> class="active" <?php endif; ?>>
                    <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/employees') }}">
                        <i class='fa fa-users'></i>
                        <span>All Employees</span>
                    </a>
                </li>

                <li <?php if (strpos(Request::url(), '/hr/admin/employees') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/corporate-objectives') }}">
                        <i class='fa fa-list'></i>
                        <span>Corporate Objectives</span>
                    </a>
                </li>
            @endif

            @if(in_array('performance', $allowedResource))
                <li class="treeview <?php if (strpos(Request::url(),'/hr/admin/performanceClosingDates') !== false || strpos(Request::url(),'/hr/admin/performanceReport') !== false):?>active<?php endif; ?>">
                    <a href="#">
                        <i class="fa fa-bar-chart"></i>
                        <span>Performance</span>
                        <i class="fa fa-angle-left pull-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/performanceClosingDates') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Closing dates</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/performanceReport') }}">
                                <i class="fa fa-table"></i>
                                <span>Reports</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            @if(in_array('appeal', $allowedResource))
                <li class="treeview <?php if (strpos(Request::url(),'/hr/admin/appeal/acknowledge') !== false || strpos(Request::url(),'/hr/admin/appeal/appeal') !== false):?> active<?php endif; ?>">
                    <a href="#">
                        <i class="fa fa-bar-chart"></i>
                        <span>Appeal</span>
                        <i class="fa fa-angle-left pull-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/appeal/acknowledge') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Acknowledge</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/appeal/appeal') }}">
                                <i class="fa fa-table"></i>
                                <span>Appeal</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            @if(in_array('objective', $allowedResource))

                <li <?php if (strpos(Request::url(),'/hr/admin/objectives') !== false):?> class="active" <?php endif; ?>>
                    <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/objectives') }}">
                        <i class='fa fa-bar-chart'></i>
                        <span>Objectives</span>

                    </a>
                </li>
            @endif

            @if(in_array('survey', $allowedResource))
                <li class="treeview <?php if (strpos(Request::url(),'/hr/admin/surveyClosingDates') !== false || strpos(Request::url(),'/hr/admin/surveyReport') !== false):?>active<?php endif; ?>">
                    <a href="#">
                        <i class="fa fa-file-text-o"></i>
                        <span>Survey</span>
                        <i class="fa fa-angle-left pull-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/surveyClosingDates') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Closing dates</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/surveyReport') }}">
                                <i class="fa fa-table"></i>
                                <span>Reports</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            @if(in_array('snapshot', $allowedResource))
                <li class="treeview <?php if (strpos(Request::url(),'/hr/admin/snapshotClosingDates') !== false || strpos(Request::url(),'/hr/admin/snapshotReport') !== false):?>active<?php endif; ?>">
                    <a href="#">
                        <i class="fa fa-bar-chart"></i>
                        <span>Snapshot</span>
                        <i class="fa fa-angle-left pull-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/snapshotClosingDates') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Closing dates</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/snapshotReport') }}">
                                <i class="fa fa-table"></i>
                                <span>Reports</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif


            @if(in_array('observation', $allowedResource))
                <li class="treeview <?php if (strpos(Request::url(),'/hr/admin/observationClosingDates') !== false || strpos(Request::url(),'/hr/admin/observationReport') !== false):?>active<?php endif; ?>">
                    <a href="#">
                        <i class="fa fa-bar-chart"></i>
                        <span>Observation</span>
                        <i class="fa fa-angle-left pull-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/observationList') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Manage List</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/observationClosingDates') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Closing dates</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/observationReport') }}">
                                <i class="fa fa-table"></i>
                                <span>Reports</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/observation/appeal') }}">
                                <i class="fa fa-calendar"></i>
                                <span>Appeals List</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif



            @if(in_array('users', $allowedResource))
                <li <?php if (strpos(Request::url(),'/hr/admin/users') !== false):?> class="active" <?php endif; ?>>
                    <a href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/users') }}">
                        <i class='fa fa-user'></i>
                        <span>Manage admin users</span>
                    </a>
                </li>
            @endif
            <!-- HR Management Menues End -->
        </ul><!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
</aside>
