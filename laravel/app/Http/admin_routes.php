<?php

	/* ================== Login Page Redirection ================== */
	Route::get('/admin', function () {
		return view('auth.login');
	});
	Route::get('/admin/login', function () {
		return view('auth.login');
	});
	Route::post('admin/login', 'Auth\AuthController@login');
	Route::get('logout', 'Auth\AuthController@logout');
	/* ================== Login Page Redirection ================== */

	$as = "";
	Route::group(['as' => $as, 'middleware' => ['auth']], function () {
		/* ================== Users ================== */
		Route::resource(config('laraadmin.adminRoute') . '/users', 'LA\UsersController');
		Route::get(config('laraadmin.adminRoute') . '/user_dt_ajax', 'LA\UsersController@dtajax');

		/* ================== Uploads ================== */
		Route::resource(config('laraadmin.adminRoute') . '/uploads', 'LA\UploadsController');
		Route::post(config('laraadmin.adminRoute') . '/upload_files', 'LA\UploadsController@upload_files');
		Route::get(config('laraadmin.adminRoute') . '/uploaded_files', 'LA\UploadsController@uploaded_files');
		Route::post(config('laraadmin.adminRoute') . '/uploads_update_caption', 'LA\UploadsController@update_caption');
		Route::post(config('laraadmin.adminRoute') . '/uploads_update_filename', 'LA\UploadsController@update_filename');
		Route::post(config('laraadmin.adminRoute') . '/uploads_update_public', 'LA\UploadsController@update_public');
		Route::post(config('laraadmin.adminRoute') . '/uploads_delete_file', 'LA\UploadsController@delete_file');

		/* ================== Roles ================== */
		Route::resource(config('laraadmin.adminRoute') . '/roles', 'LA\RolesController');
		Route::get(config('laraadmin.adminRoute') . '/role_dt_ajax', 'LA\RolesController@dtajax');
		Route::post(config('laraadmin.adminRoute') . '/save_module_role_permissions/{id}', 'LA\RolesController@save_module_role_permissions');

		/* ================== Permissions ================== */
		Route::resource(config('laraadmin.adminRoute') . '/permissions', 'LA\PermissionsController');
		Route::get(config('laraadmin.adminRoute') . '/permission_dt_ajax', 'LA\PermissionsController@dtajax');
		Route::post(config('laraadmin.adminRoute') . '/save_permissions/{id}', 'LA\PermissionsController@save_permissions');

		/* ================== Departments ================== */
		Route::resource(config('laraadmin.adminRoute') . '/departments', 'LA\DepartmentsController');
		Route::get(config('laraadmin.adminRoute') . '/department_dt_ajax', 'LA\DepartmentsController@dtajax');

		/* ================== Employees ================== */
		Route::resource(config('laraadmin.adminRoute') . '/employees', 'LA\EmployeesController');
		Route::get(config('laraadmin.adminRoute') . '/employee_dt_ajax', 'LA\EmployeesController@dtajax');
		Route::post(config('laraadmin.adminRoute') . '/change_password/{id}', 'LA\EmployeesController@change_password');

		/* ================== Organizations ================== */
		Route::resource(config('laraadmin.adminRoute') . '/organizations', 'LA\OrganizationsController');
		Route::get(config('laraadmin.adminRoute') . '/organization_dt_ajax', 'LA\OrganizationsController@dtajax');

		/* ================== Backups ================== */
		Route::resource(config('laraadmin.adminRoute') . '/backups', 'LA\BackupsController');
		Route::get(config('laraadmin.adminRoute') . '/backup_dt_ajax', 'LA\BackupsController@dtajax');
		Route::post(config('laraadmin.adminRoute') . '/create_backup_ajax', 'LA\BackupsController@create_backup_ajax');
		Route::get(config('laraadmin.adminRoute') . '/downloadBackup/{id}', 'LA\BackupsController@downloadBackup');

		/* ================== HR Management Routes Start ================== */

		/* ================== Default page ================================ */
		Route::get(config('laraadmin.adminRoute'), function () {
			return redirect(config('laraadmin.adminRoute') . '/hr/admin/employees');
		});
		Route::get(config('laraadmin.adminRoute') . '/hr/admin', function () {
			return redirect(config('laraadmin.adminRoute') . '/hr/admin/employees');
		});
		/* ================== Default page ================================ */

		/* Employees */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/employees', 'HR\Admin\EmployeesController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/employee_data_ajax', 'HR\Admin\EmployeesController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/addEmployee', 'HR\Admin\EmployeesController@addEmployee');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/editEmployee/{id}', 'HR\Admin\EmployeesController@editEmployee');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/deleteEmployee/{id}', 'HR\Admin\EmployeesController@deleteEmployee');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/passwordEmployee/{id}', 'HR\Admin\EmployeesController@setEmployeePassword');
        Route::post(config('laraadmin.adminRoute') . '/hr/admin/employeePasswordSubmit', 'HR\Admin\EmployeesController@employeePasswordSubmit');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/importEmployee', 'HR\Admin\EmployeesController@importEmployee');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/employee/downloadSample', 'HR\Admin\EmployeesController@downloadImportSample');
        Route::post(config('laraadmin.adminRoute') . '/hr/admin/employeeSubmit', 'HR\Admin\EmployeesController@employeeSubmit');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/importEmployeeSubmit', 'HR\Admin\EmployeesController@importEmployeeSubmit');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/exportEmployee', 'HR\Admin\EmployeesController@exportEmployee');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/employee/assign-manager', 'HR\Admin\EmployeesController@importAssignAdminManager');
        Route::post(config('laraadmin.adminRoute') . '/hr/admin/employee/import-assign-manager-submit', 'HR\Admin\EmployeesController@importAssignManagerSubmit');
        /* Employees */


        /* Corporate Objectives */
        Route::resource(config('laraadmin.adminRoute') . '/hr/admin/corporate-objectives', 'HR\Admin\CorporateObjectivesController');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate_obj_data_ajax', 'HR\Admin\CorporateObjectivesController@dataAjax');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/add', 'HR\Admin\CorporateObjectivesController@add');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/edit/{id}', 'HR\Admin\CorporateObjectivesController@edit');
        Route::post(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/submit/', 'HR\Admin\CorporateObjectivesController@submit');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/delete/{id}', 'HR\Admin\CorporateObjectivesController@delete');
        Route::post(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/importAssignSubmit', 'HR\Admin\CorporateObjectivesController@importAssignSubmit');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/import', 'HR\Admin\CorporateObjectivesController@import');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/downloadSample', 'HR\Admin\CorporateObjectivesController@downloadImportSample');
        Route::post(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/import/submit', 'HR\Admin\CorporateObjectivesController@importCOSubmit');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/export', 'HR\Admin\CorporateObjectivesController@export');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/assignEmployee', 'HR\Admin\CorporateObjectivesController@assignEmployee');


        /* Corporate Objectives */

		/* Objectives */
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/objectives', 'HR\Admin\EmployeesController@objectiveIndex');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/objective_data_ajax', 'HR\Admin\EmployeesController@objectiveDataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/lockObjective', 'HR\Admin\EmployeesController@lockObjective');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/unlockObjective/{id}/{unlockLevel}', 'HR\Admin\EmployeesController@unlockObjective');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/exportObjective', 'HR\Admin\EmployeesController@exportObjective');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/exportBulkObjective', 'HR\Admin\EmployeesController@exportBulkObjective');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective/{id}', 'HR\Admin\EmployeesController@viewEmployeeObjective');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/employees/objectiveSubmit', 'HR\Admin\EmployeesController@objectiveSubmit');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/employees/printObjective/{id}', 'HR\Admin\EmployeesController@printObjective');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/importObjective', 'HR\Admin\EmployeesController@importObjective');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/importObjectiveSubmit', 'HR\Admin\EmployeesController@importObjectiveSubmit');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/email-notification-objective-all', 'HR\Admin\EmployeesController@emailNotificationObjectiveAll');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin//hr/admin/email-notification-objective/{id}', 'HR\Admin\EmployeesController@emailNotificationObjective');
		/* Objectives */

		/* Users */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/users', 'HR\Admin\UsersController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/addUser', 'HR\Admin\UsersController@addUser');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/editUser/{id}', 'HR\Admin\UsersController@editUser');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/deleteUser/{id}', 'HR\Admin\UsersController@deleteUser');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/user_data_ajax', 'HR\Admin\UsersController@dataAjax');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/userSubmit', 'HR\Admin\UsersController@userSubmit');
		/* Users */

		/* Appeal & Acknowledge */
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/appeal/acknowledge', 'HR\Admin\AppealAcknowledgeController@acknowledge');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/acknowledge_data_ajax', 'HR\Admin\AppealAcknowledgeController@acknowledgeDataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/appeal/appeal', 'HR\Admin\AppealAcknowledgeController@appeal');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/appeal_data_ajax', 'HR\Admin\AppealAcknowledgeController@appealDataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/appeal/view/{empCode}', 'HR\Admin\AppealAcknowledgeController@viewAppeal');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/appeal/download/{file}', 'HR\Admin\AppealAcknowledgeController@download');
		/* Appeal & Acknowledge */

		/* Performance */

		/* Closing Date */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/performanceClosingDates', 'HR\Admin\PerformanceController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance_closing_date_data_ajax', 'HR\Admin\PerformanceController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance/addDate', 'HR\Admin\PerformanceController@addDate');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance/editDate/{id}', 'HR\Admin\PerformanceController@editDate');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/performance/closingDateSubmit', 'HR\Admin\PerformanceController@closingDateSubmit');
		/* Closing Date */

		/* Report */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/performanceReport', 'HR\Admin\PerformanceReportController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance_report_data_ajax', 'HR\Admin\PerformanceReportController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performanceReport/view/{id}', 'HR\Admin\PerformanceReportController@viewReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance_report_view_data_ajax/{reportId}', 'HR\Admin\PerformanceReportController@viewReportDataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance/view/{reportId}/{employeeId}', 'HR\Admin\PerformanceReportController@viewEmployeePerformance');
        Route::get(config('laraadmin.adminRoute') . '/hr/admin/performance/delete/{reportId}/{employeeId}', 'HR\Admin\PerformanceReportController@deleteEmployeePerformance');
		Route::post(config('laraadmin.adminRoute') . '/hr/employee/employeePerformanceSubmit', 'HR\Admin\PerformanceReportController@employeePerformanceSubmit');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/employees/viewPerformance/{employeeId}', 'HR\Admin\PerformanceReportController@viewRecentEmployeePerformance');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performanceReport/download/{reportId}', 'HR\Admin\PerformanceReportController@downloadPerformancePointReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performanceObjectiveReport/download/{reportId}', 'HR\Admin\PerformanceReportController@downloadPerformanceObjectiveReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/performanceGoalsLibraryReport/download/{reportId}', 'HR\Admin\PerformanceReportController@downloadPerformanceGoalsLibraryReport');


		/* Report */

		/* Performance */

		/* Snapshot */

		/* Closing Date */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/snapshotClosingDates', 'HR\Admin\SnapshotController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot_closing_date_data_ajax', 'HR\Admin\SnapshotController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot/addDate', 'HR\Admin\SnapshotController@addDate');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot/editDate/{id}', 'HR\Admin\SnapshotController@editDate');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/snapshot/closingDateSubmit', 'HR\Admin\SnapshotController@closingDateSubmit');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot/sendEmailToManagers', 'HR\Admin\SnapshotController@sendEmailToManagers');
		/* Closing Date */

		/* Report */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/snapshotReport', 'HR\Admin\SnapshotReportController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot_report_data_ajax', 'HR\Admin\SnapshotReportController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshotReport/view/{id}', 'HR\Admin\SnapshotReportController@viewReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot_report_view_data_ajax/{reportId}', 'HR\Admin\SnapshotReportController@viewReportDataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot/view/{reportId}/{employeeId}', 'HR\Admin\SnapshotReportController@viewEmployeeSnapshot');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshot/reset/{reportId}/{employeeId}', 'HR\Admin\SnapshotReportController@resetEmployeeSnapshot');
		Route::post(config('laraadmin.adminRoute') . '/hr/employee/employeeSnapshotSubmit', 'HR\Admin\SnapshotReportController@employeeSnapshotSubmit');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/employees/viewSnapshot/{employeeId}', 'HR\Admin\SnapshotReportController@viewRecentEmployeeSnapshot');

		Route::get(config('laraadmin.adminRoute') . '/hr/admin/snapshotReport/download/{reportId}', 'HR\Admin\SnapshotReportController@downloadReport');
		/* Report */

		/* Snapshot */

		/* Survey */

		/* Closing Date */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/surveyClosingDates', 'HR\Admin\SurveyController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/survey_closing_date_data_ajax', 'HR\Admin\SurveyController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/survey/addDate', 'HR\Admin\SurveyController@addDate');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/survey/editDate/{id}', 'HR\Admin\SurveyController@editDate');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/survey/closingDateSubmit', 'HR\Admin\SurveyController@closingDateSubmit');
		/* Closing Date */

		/* Report */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/surveyReport', 'HR\Admin\SurveyReportController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/survey_report_data_ajax', 'HR\Admin\SurveyReportController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/surveyReport/view/{id}', 'HR\Admin\SurveyReportController@viewReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/survey_report_view_data_ajax/{reportId}', 'HR\Admin\SurveyReportController@viewReportDataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/survey/report/lock', 'HR\Admin\SurveyReportController@lockSurvey');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/surveyReport/download/{reportId}', 'HR\Admin\SurveyReportController@downloadReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/surveyReport/viewEmployeeSurvey/{reportId}/{employeeId}', 'HR\Admin\SurveyReportController@viewEmployeeSurvey');
		/* Report */

		/* Survey */


		/* Observation */

		/* Closing Date */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/observationClosingDates', 'HR\Admin\ObservationController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation_closing_date_data_ajax', 'HR\Admin\ObservationController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/addDate', 'HR\Admin\ObservationController@addDate');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/editDate/{id}', 'HR\Admin\ObservationController@editDate');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/observation/closingDateSubmit', 'HR\Admin\ObservationController@closingDateSubmit');
		/* Closing Date */

		/* Report */
		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/observationReport', 'HR\Admin\ObservationReportController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation_report_data_ajax', 'HR\Admin\ObservationReportController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observationReport/view/{id}', 'HR\Admin\ObservationReportController@viewReport');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation_report_view_data_ajax/{reportId}', 'HR\Admin\ObservationReportController@viewReportDataAjax');


		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/view/{reportId}/{employeeId}', 'HR\Admin\ObservationReportController@viewEmployeeObservation');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observationReport/download/{reportId}', 'HR\Admin\ObservationReportController@downloadReport');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/observationReport/observationSubmit', 'HR\Admin\ObservationReportController@observationSubmit');

		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observationPointReport/download/{reportId}', 'HR\Admin\ObservationReportController@downloadObservationPointsReport');
		/* Report */


		Route::resource(config('laraadmin.adminRoute') . '/hr/admin/observationList', 'HR\Admin\ObservationListController');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation_list_data_ajax', 'HR\Admin\ObservationListController@dataAjax');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observationList/addObservationList', 'HR\Admin\ObservationListController@addObservationList');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observationList/editList/{id}', 'HR\Admin\ObservationListController@editList');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observationList/deleteList/{id}', 'HR\Admin\ObservationListController@deleteList');
		Route::post(config('laraadmin.adminRoute') . '/hr/admin/observationList/observationListSubmit', 'HR\Admin\ObservationListController@observationListSubmit');


		/* Appeal & Acknowledge */

		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/appeal', 'HR\Admin\ObservationAppealController@appeal');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation_appeal_data_ajax', 'HR\Admin\ObservationAppealController@appealDataAjax');


		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/appealComments/{empCode}', 'HR\Admin\ObservationAppealController@appealComments');
		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation_comments_data_ajax/{employeeId}',
			'HR\Admin\ObservationAppealController@appealCommentDataAjax');

		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/appealView/{appealId}/{employeeId}', 'HR\Admin\ObservationAppealController@viewAppeal');

		Route::post(config('laraadmin.adminRoute') . '/hr/admin/observation/appealResponseSubmit', 'HR\Admin\ObservationAppealController@appealResponseSubmit');

		Route::get(config('laraadmin.adminRoute') . '/hr/admin/observation/appealExport', 'HR\Admin\ObservationAppealController@appealExport');

		/* Appeal & Acknowledge */


		/* Observation */

		/* ================== HR Management Routes End ================== */


	});
