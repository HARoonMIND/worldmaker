<html>
<body>
<div>
    <p>Dear {{$manager_name}},</p>
    <p>As we are mid-way through the FY 2020’2021 , we request you to kindly dedicate some time out to have a F2F(Face
        to Face) conversation with all Employee listed below to discuss the performance progress and check if the
        objectives are ON or OFF Track .</p>
    <p>Please complete the Performance Snapshot(Mid-Year Review) by, no later than January 21st, 2021 .</p>
    <table width="100%" cellpadding="0" cellspacing="0" style="min-width:100%;">
        <thead>
        <th scope="col"
            style="padding:5px; font-family: Arial,sans-serif; font-size: 16px; line-height:20px;line-height:30px">
            Employee ID
        </th>
        <th scope="col"
            style="padding:5px; font-family: Arial,sans-serif; font-size: 16px; line-height:20px;line-height:30px">
            Employee Name
        </th>
        <th scope="col"
            style="padding:5px; font-family: Arial,sans-serif; font-size: 16px; line-height:20px;line-height:30px">
            Snapshot Url
        </th>
        </thead>
        <tbody>
        <?php foreach($all_employess as $employee): ?>
        <tr>
            <td align="middle"
                style="padding:5px; font-family: Arial,sans-serif; font-size: 16px; line-height:20px;"><?php echo $employee->emp_code ?></td>
            <td align="middle"
                style="padding:5px; font-family: Arial,sans-serif; font-size: 16px; line-height:20px;"><?php echo $employee->name ?></td>
            <td align="middle" style="padding:5px; font-family: Arial,sans-serif; font-size: 16px; line-height:20px;"><a
                        href="<?php echo 'https://assessment.sportscorner.qa/hr/employee/viewSnapshotByMail/'.$employee->emp_code ?>">{{ 'Click Here' }}</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>

