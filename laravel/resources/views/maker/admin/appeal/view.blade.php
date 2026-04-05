@extends("la.layouts.app")

@section("contentheader_title", "Appeal - " . $employee->name . ' ( ' . $employee->emp_code . ' ) ')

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
                        @if($manager)
                            <th>Manager</th>
                            <td>{{$manager}}</td>
                        @endif
                    </tr>
                    </tbody>
                </table>
            </div>
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <tbody>
                <tr>
                    <th>Comment</th>
                    <td><?= nl2br($appeal_data->appeal_comment); ?></td>
                </tr>
                <tr>
                    <th>Attachment</th>
                    <td>
                        <?php if($appeal_data->appeal_file_path) { ?>
                            <?php
                            $files = [];
                            $path = str_replace('laravel/public/', '', public_path($appeal_data->appeal_file_path));
                            if (is_dir($path)) {
                                foreach (scandir($path) as $file) {
                                    if (!in_array($file, ['.', '..'])) {
                                        $files[] = $file;
                                    }
                                }
                            }
                            ?>
                            <?php if(count($files)) { ?>
                                <?php foreach($files as $fileName){ ?>
                        <a href="{{url(config('laraadmin.adminRoute') . '/hr/admin/appeal/download/'.base64_encode($path.$fileName))}}"><?= $fileName; ?></a></br>
                        <?php } ?>
                    <?php } else { ?>
                        {{'No attachment available.'}}
                        <?php } ?>
                    <?php } else { ?>
                        {{'No attachment available.'}}
                        <?php }?>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection