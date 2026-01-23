<?php

	namespace App\Jobs;

	use App\Jobs\Job;
	use Illuminate\Queue\SerializesModels;
	use Illuminate\Queue\InteractsWithQueue;
	use Illuminate\Contracts\Queue\ShouldQueue;
	use App\Models\HR\Employee;
	use Mail;
    use App\Http\Controllers\Maker\Admin\Resource;

	class SendBulkQueueEmail extends Job implements ShouldQueue
	{
		use InteractsWithQueue, SerializesModels;

		public $timeout = 7200;
		protected $details; // 2 hours

		/**
		 * Create a new job instance.
		 *
		 * @return void
		 */
		public function __construct($details)
		{
			$this->details = $details;
		}

		/**
		 * Execute the job.
		 *
		 * @return void
		 */
		public function handle()
		{
			$managers = Employee::where('is_manager', '=', 1)->get();
			if (count($managers)) {
				foreach ($managers as $manager) {
					$assignedEmployee = Employee::where('manager_emp_code', '=', $manager->emp_code)->get();
					if (count($assignedEmployee) > 0) {
						\Mail::send('hr.emails.snapshot.notifyManager', ['all_employess' => $assignedEmployee, 'manager_name' => $manager->name,], function ($message) use ($manager) {
							$message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
							$message->to($manager->email, $manager->name)
								->subject('Snapshot Notification');
						});
					}
				}
			}
		}
	}
