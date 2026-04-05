@extends("maker.layouts.app")

@section("contentheader_title", "Job Assignment Survey")

<?php
/** Variable Initialization**/
$rowCount = 0;
$minRowCount = 5;
$maxRowCount = 20;
/** Variable Initialization**/
?>
@section("main-content")
    @include("maker.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>Student Id</th>
                        <td>{{$employee->emp_code}}</td>
                        <th>Name</th>
                        <td>{{$employee->name}}</td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td>{{$employee->department}}</td>
                        <th>Job Title</th>
                        <td>{{$employee->job_title}}</td>
                    </tr>
                    <tr>
                        <th>Hiring Date</th>
                        <td>{{$employee->date_hire}}</td>
                        <th>No. of Work Hours/day</th>
                        <td>{{8}}</td>
                    </tr>
                    <tr>
                        <th>Company/BU</th>
                        <td>{{$employee->company_bu}}</td>
                        <th>Work Location</th>
                        <td>{{$employee->work_location}}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <form action="{{url('hr/student/surveySubmit')}}" method="POST" autocomplete="off" accept-charset="UTF-8">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <table class="table w-100" id="surveyTable">
                    <thead>
                    <tr>
                        <th scope="col">Job Assignments/Tasks</th>
                        <th scope="col">Expected Work Output</th>
                        <th scope="col">Ave. Completion Time per Task (Minutes)</th>
                        <th scope="col">No. of Daily Load</th>
                        <th scope="col">Actions</th>
                    </tr>
                    </thead>
                    <tbody style="background-color: #f7f7f7; color: #696969">
                    <?php for($i = 1; $i <= 5; $i++) { $rowCount++ ?>
                    <tr>
                        <td>
                            <textarea type="text" class="form-control" name="survey[<?= $rowCount; ?>][job_assignment]"
                                      required></textarea>
                        </td>
                        <td>
                            <textarea type="text" class="form-control"
                                      name="survey[<?= $rowCount; ?>][expected_work_output]" required></textarea>
                        </td>
                        <td>
                            <input type="text" class="form-control validate-number"
                                   name="survey[<?= $rowCount; ?>][avg_completion_time_per_task]" required/>
                        </td>
                        <td>
                            <input type="text" class="form-control validate-number"
                                   name="survey[<?= $rowCount; ?>][number_of_daily_load]" required/>
                        </td>
                        <td>
                            <a class="nav-link delete-row"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                    </tbody>
                </table>
                <table class="table w-100">
                    <tbody>
                    <tr>
                        <td scope="col" colspan="3">
                            <div class="text-center">
                                <button id="survey-add-more" name="survey-add-more" type="button"
                                        class="btn btn-primary">
                                    Add More
                                </button>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="text-center" style="margin:0 auto">
                    <button id="survey-submit" name="survey_submit" type="submit" class="btn btn-primary" disabled>
                        Submit Survey
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    <style type="text/css">
        .validation-error {
            border-color: red;
        }
    </style>
@endpush
@push('scripts')
    <script>
        var rowCount = parseInt('<?= $rowCount;?>');
        var minRowCount = parseInt('<?= $minRowCount;?>');
        var maxRowCount = parseInt('<?= $maxRowCount;?>');
        enableDisableSubmitButton();
        /** Delete Row **/
        $('#surveyTable').on('click', '.delete-row', function () {
            $(this).closest('tr').remove();
            enableDisableSubmitButton();
            showHideAddMoreButton();
        });
        /** Delete Row **/

        /* Validation */
        $('#surveyTable').on('change', '.validate-number', function () {
            var validationClass = 'validation-error';
            var current_elem = jQuery(this).attr('name');
            var patt1 = /^[0-9]\d*(\.\d+)?$/.test(jQuery(this).val());
            if (!patt1) {
                jQuery(this).val('');
                if (!jQuery(this).hasClass(validationClass)) {
                    jQuery(this).addClass(validationClass)
                }
            } else {
                if (jQuery(this).hasClass(validationClass)) {
                    jQuery(this).removeClass(validationClass)
                }
            }
        });
        /* Validation */

        /** Add Row **/
        $('body').on('click', '#survey-add-more', function () {
            if (canAddRow()) {
                rowCount++;
                var rowHtml = '';
                rowHtml += "<tr>";
                rowHtml += "<td>";
                rowHtml += "<textarea type=\"text\" class=\"form-control\" name=\"survey[" + rowCount + "][job_assignment]\" required ></textarea>";
                rowHtml += "</td>";
                rowHtml += "<td>";
                rowHtml += "<textarea type=\"text\" class=\"form-control\" name=\"survey[" + rowCount + "][expected_work_output]\" required></textarea>"
                rowHtml += "</td>";
                rowHtml += "<td>";
                rowHtml += "<input type=\"text\" class=\"form-control validate-number\" name=\"survey[" + rowCount + "][avg_completion_time_per_task]\" required/>"
                rowHtml += "</td>";
                rowHtml += "<td>";
                rowHtml += "<input type=\"text\" class=\"form-control validate-number\" name=\"survey[" + rowCount + "][number_of_daily_load]\" required/>";
                rowHtml += "</td>";
                rowHtml += "<td>";
                rowHtml += "<a class=\"nav-link delete-row\"><i class=\"fa fa-trash\"></i></a>";
                rowHtml += "</td>";
                rowHtml += "</tr>";
                $('#surveyTable tbody').append(rowHtml);
            }
            enableDisableSubmitButton();
            showHideAddMoreButton();
        });

        /** Add Row **/

        /** Get Row Count **/
        function getSurveyRowCount() {
            return $("#surveyTable tbody").find('tr').length;
        }

        /** Get Row Count **/

        /** Can add more row **/
        function canAddRow() {
            if (getSurveyRowCount() < maxRowCount) {
                return true;
            }
            return false;
        }

        /** Can add more row **/

        /** Show Hide add more button **/
        function showHideAddMoreButton() {
            if (getSurveyRowCount() >= maxRowCount) {
                $('#survey-add-more').hide();
            } else {
                $('#survey-add-more').show();
            }
        }

        /** Show Hide add more button **/

        /** Enable Disable Submit Button **/
        function enableDisableSubmitButton() {
            var surveyRowCount = getSurveyRowCount();
            if (surveyRowCount >= minRowCount && surveyRowCount <= maxRowCount) {
                $("#survey-submit").attr('disabled', false);
            } else {
                $("#survey-submit").attr('disabled', true);
            }
        }

        /** Enable Disable Submit Button **/
    </script>
@endpush