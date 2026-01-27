<html>
<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>

<style>
    .employee-info-wrapper {
        border: 1px solid #333;
    }

    .employee-info-inner-wrapper > tbody > tr > td, .employee-info-wrapper > tbody > tr > td, .objective-wrapper, .remarks-wrapper {
        border: 1px solid #333 !important;
    }

    table.employee-info-inner-wrapper {
        border: 1px solid #333;
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .objective-inner-wrapper h4 {
        text-decoration: underline;
        font-weight: bold;
        margin-top: 0;
    }

    .objective-inner-wrapper table tr td:first-child {
        font-weight: bold;
        width: 20%;
    }

    .employee-info-wrapper table tr td:first-child {
        font-weight: bold;
    }


    .objective-inner-wrapper table tbody tr td {
        border: none !important;
    }

    .objective-inner-wrapper > table > tbody > tr {
        border-bottom: 2px solid #ddd;
    }

    .objective-wrapper thead tr td, .remarks-wrapper thead tr td, .employee-info-wrapper thead tr td {
        border: 1px solid #333 !important;
        font-weight: bold;
    }

    .employee-info-inner-wrapper tr td {
        font-size: 12px;
        padding-top: 5px !important;
        padding-bottom: 5px !important;
    }

    .table tbody {
        font-size: 12px;
    }

    .objective-inner-wrapper tbody td {
        padding-top: 5px !important;
        padding-bottom: 5px !important;
    }

    .objective-inner-wrapper table table {
        margin-bottom: 8px;
    }


</style>

<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h3 style="font-weight:bold">Performance Snapshot</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <table class="table employee-info-wrapper">
                <thead>
                <tr>
                    <td align="center">Employee Information</td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <table class="employee-info-inner-wrapper table">
                            <tr>
                                <td>
                                    Name
                                </td>
                                <td>
                                    {{$employee->name}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Employee Id
                                </td>
                                <td>
                                    {{$employee->emp_code}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Department
                                </td>
                                <td>
                                    {{$employee->department}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Line Manager
                                </td>
                                <td>
                                    {{$manager}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Job Title
                                </td>
                                <td>
                                    {{$employee->job_title}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Hiring Date
                                </td>
                                <td>
                                    {{$employee->date_hire}}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Work Location
                                </td>
                                <td>
                                    {{$employee->work_location}}
                                </td>
                            </tr>

                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <table class="table objective-wrapper">
                <thead>
                <tr>
                    <td align="center">Functional Objectives</td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <div class="objective-inner-wrapper">
                            <table class="table">
                                <?php $objCount = 1; ?>

                                @if ($employeeObjectives && $snapshot_status)
                                    <?php
                                            $snapshot_status = json_decode($snapshot_status, true);

                                    ?>
                                    <?php foreach ($employeeObjectives as $key => $value): ?>

                                        <?php

                                            if(isset($snapshot_status[$value['objective_id']]) && $snapshot_status[$value['objective_id']] == "on_track"){
                                                $snapShotStaus = 'On Track';
                                            }else{
                                                $snapShotStaus = 'Off Track';
                                            }
                                        ?>
                                    <tr>
                                        <td>
                                            <table class="table">
                                                <tr>
                                                    <td colspan="2">
                                                        <h4>Objective (<?= $objCount; ?>):</h4>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Objective</td>
                                                    <td><?= $value['objective']; ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Weight</td>
                                                    <td><?= $value['weight'];?></td>
                                                </tr>
                                                <tr>
                                                    <td>Measures</td>
                                                    <td><?= $value['measure']; ?></td>
                                                </tr>

                                                <tr>
                                                    <td>Performance Snapshot Status</td>
                                                    <td><?= $snapShotStaus ?></td>
                                                </tr>

                                            </table>
                                        </td>
                                    </tr>
                                    <?php $objCount++; endforeach;?>
                                @else
                                    <tr class="text-center">
                                        <td colspan="4">No Snapshot available</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <table class="table remarks-wrapper">
                <thead>
                <tr>
                    <td align="center" colspan="2">Direct Line Manager Remarks</td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td colspan="2">
                        <div class="question">
                            <p style="font-weight:bold">Have you met and discussed the objectives with the employee?</p>
                            <p><?php

                                        if(isset($is_met_employee) && $is_met_employee == "1"){
                                            echo 'Yes';
                                        }else{
                                            echo 'No';
                                        }
                                        ?></p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold">
                        Other Remarks
                    </td>
                    <td>
                        <?php if ($manager_comment){
                            echo $manager_comment;
                        }else{
                            echo '-';
                        }?>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-center">
            © <?= date('Y'); ?> Blue Group - All Rights Reserved
        </div>
    </div>
</div>
</body>
</html>