<?php

namespace App\Console\Commands;

use App\Http\Controllers\Maker\Admin\Resource;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\HR\Objective;
use App\Models\HR\Employee;
use Illuminate\Support\Facades\DB;
use App\Models\HR\EmployeeObjective;

class SendObjectiveReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:objectives';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders to staff and managers for pending objective setting';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->sendStaffReminders();
        // $this->sendManagerReminders();
        $this->info('Objective reminders sent successfully.');
    }

    private function sendStaffReminders()
    {
        $records = [["Haroon Khan", "haroon.khan@tbg.qa"]];
        $records = [
            ['Marvin Cruz Artiaga', 'marvin.artiaga@tbg.qa'],
            ['Almuaibid Hamad Fawzi A', 'hamad.muaibid@scqatar.com'],
            ['Andarath Aboobacker', 'abubaker@scqatar.com'],
            ['Assaraff Olat', 'ashraf@scqatar.com'],
            ['Manaf Chinnali Kunhamu', 'manaf005@gmail.com'],
            ['Muhammed Kunju Abdul Sathar', 'abdul.sathar@tbg.qa'],
            ['Mohamed Abdelsattar Mohamed Ali', 'mohamed.sattar@scqatar.com'],
            ['Mohamed Rinaz Mohamed Farook', 'rinasmohamad1@gmail.com'],
            ['Mohamed Sajidh Salaldeen', 'sajidhsaladeen@gmail.com'],
            ['Hadeer Abdelaziz Ali Mohmoud Ibrahim Massyal', 'hadeer.abdelaziz@tbg.qa'],
            ['Ahmed Abdelbaset Abdelmongi Abdelaal', 'ahmed.abdelaal@tbg.qa'],
            ['Fathees Ahamed Jalaldeen', 'fathees93@gmail.com'],
            ['Nashath Mohamed Nazeer', 'Nash.Naaz@yahoo.com'],
            ['Mohamed Galal Anwar', 'mohamed.galal@scqatar.com'],
            ['Mohamed Rishan Latheef', 'mohamedrishan31@gmail.com']];
        /*
                $records = DB::table('employee_objectives')
                    ->whereYear('employee_objectives.updated_at', '=', 2025) // Ensure operator is included
                    ->where('employee_objectives.submitted_by', 0)
                    ->join('employees', 'employee_objectives.emp_code', '=', 'employees.emp_code')
                    ->select('employee_objectives.*', 'employees.name', 'employees.email') // Fetch email field
                    ->get();
        */


        /*if ($objectives) {
            $employeeObjectives = $objectives;
        }*/
        /*return $employeeObjectives;*/


        foreach ($records as $staff) {

            Mail::raw("Dear {$staff[0]},\n\nThis is a reminder to complete your objective setting for FY 2025 in the Performance System. Please ensure your objectives are submitted at your earliest convenience to meet the necessary deadlines.\n\nIf you need any assistance, feel free to reach out.\n\nBest regards,\nTalent Development Team", function ($message) use ($staff) {
                $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                $message->to($staff[1])->subject('Reminder: Complete Your FY 2025 Objective Setting');
            });
            echo "Email sent to " . $staff[0] . "\n";
            /*  Mail::send('hr.emails.resetPassword', $emailData, function ($message) use ($employee) {
                  $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                  $message->to($employee->email, $employee->name)->subject('Change Password Request');
              });*/


        }
    }

    /*testing only */
    private function sendManagerReminders()
    {
        // Fetch managers who have pending reviews
        /* $managers = User::whereHas('managedObjectives', function ($query) {
             $query->where('status', '!=', 'Complete')
                 ->where('fiscal_year', 2025);
         })->get();*/
        $managers = [['haroon Khan', 'haroon.khan@tbg.qa']];
        foreach ($managers as $manager) {
            Mail::raw("Dear {$manager[0]},\n\nThis is a reminder that the self-submissions for FY 2025 objectives from your team members are pending your review. Kindly complete the review process in the Performance System as soon as possible.\n\nThank you for your prompt attention to this matter.\n\nBest regards,\nTalent Development Team", function ($message) use ($manager) {
                $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                $message->to($manager[1])->subject('Action Required: Review Staff FY 2025 Objectives');
            });
        }
    }
}
