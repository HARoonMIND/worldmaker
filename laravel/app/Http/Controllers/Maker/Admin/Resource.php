<?php

namespace App\Http\Controllers\Maker\Admin;

use Illuminate\Support\Facades\Auth;

	class Resource
	{
		const MAIL_SENDER_NAME = 'Talent Development';

//		const MAIL_SENDER_EMAIL = 'talent.development@tbg.qa';
		const MAIL_SENDER_EMAIL = 'helpdesk@tbg.qa';

		const ADMIN_NAME = 'Talent Development';

		const ADMIN_EMAIL = 'helpdesk@tbg.qa';

		private $allowedResource = [];

		public function allowedAdminResource($resource)
		{

			if ($this->isSuperAdmin()) {
				return true;
			}
			if (in_array($resource, $this->getAllowedResource())) {
				return true;
			}
			return false;
		}

		private function isSuperAdmin()
		{
			if (count($this->getAllowedResource()) == 6) {
				return true;
			}
			return false;
		}

		private function getAllowedResource()
		{
			if (!$this->allowedResource) {
				$currentUser = Auth::user();
				$this->allowedResource = $currentUser->allowed_resource;
			}
			return $this->allowedResource;
		}

		public function getDefaultRedirectUrl()
		{
			if ($this->isSuperAdmin()) {
				return config('laraadmin.adminRoute') . "/hr/admin/employees";
			}

			$resources = $this->getAllowedResource();

			if (in_array('performance', $resources)) {
				return config('laraadmin.adminRoute') . "/hr/admin/performanceReport";
			}

			if (in_array('objective', $resources)) {
				return config('laraadmin.adminRoute') . "/hr/admin/objectives";
			}

			if (in_array('survey', $resources)) {
				return config('laraadmin.adminRoute') . "/hr/admin/surveyReport";
			}

			if (in_array('snapshot', $resources)) {
				return config('laraadmin.adminRoute') . "/hr/admin/snapshotReport";
			}

			if (in_array('appeal', $resources)) {
				return config('laraadmin.adminRoute') . "/hr/admin/appeal/acknowledge";
			}

			return config('laraadmin.adminRoute') . "/hr/admin/users";
		}
	}
