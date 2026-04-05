@extends("la.layouts.app")

@section("contentheader_title", "Observation")

@section("headerElems")
@endsection

@section("main-content")
    @include("maker.message")
    <div class="box box-success">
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


            <?php foreach($employeeObservations as $observation): ?>
            <h3><?php //echo 'List Name- '. $observation['name'];  ?></h3>

            <table class="table w-100" id="observationTable" style="margin-top: 20px">
                <thead>
                <tr>
                    <th scope="col">Observations</th>
                    <th scope="col">Points</th>
                </tr>
                </thead>
                <tbody style="background-color: #f7f7f7; color: #696969">
                <?php foreach($observation['points'] as $pointId => $point):?>
                <tr>
                    <td>
                        <?php echo $point['label'];  ?>
                    </td>

                    <td>
                        <?php echo $point['count'];  ?>

                        <a href="#" class="edit-observation">Edit</a>

                        <div class="observation-edit-box" style="display:none">
                            <form onsubmit="return validate(this);"
                                  action="{{url(config('laraadmin.adminRoute') . '/hr/admin/observationReport/observationSubmit')}}"
                                  method="post" autocomplete="off">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <input type="hidden" name="employee_id" value="{{$employee->id}}">

                                <input type="hidden" name="closing_date" value="{{$closingDate}}">

                                <input type="hidden" name="point_id" value="{{$pointId}}">

                                <input type="text" name="points" value="{{$point['count']}}"
                                       style="width: 50px;height: 36px;text-align: center;">

                                <button name="manager_observation_submit" type="submit" value="1"
                                        class="btn btn-primary" style="width: 70px !important;">Submit
                                </button>
                                <button type="button" value="1" class="btn btn-primary cancel-observation"
                                        style="width: 70px !important;">Cancel
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach;?>

                </tbody>
            </table>

            <table class="table w-100 tablemanager" id="observationTable">
                <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Date</th>
                    <th scope="col">Observation Type</th>
                    <th scope="col">Manager Comment</th>
                    <th scope="col">Appeal</th>
                </tr>
                </thead>
                <tbody style="background-color: #f7f7f7; color: #696969">
                <?php $commentCount = 1;?>
                <?php foreach($observation['comments'] as $comment):?>
                <tr>
                    <td><?php echo $commentCount;  ?></td>
                    <td><?php echo $comment['created_at'];  ?></td>
                    <td><?php echo $observation['points'][$comment['observation_id']]['label'];  ?></td>
                    <td><?php echo $comment['comment'];;  ?></td>
                    <td>
                        <?php if($comment['employee_comment']):?>
                        <a href="{{url(config('laraadmin.adminRoute') . '/hr/admin/observation/appealView')}}/<?= $comment['id'],'/'.$comment['employee_id']?>">View</a>
                        <?php endif;?>

                    </td>
                    <?php $commentCount++;?>
                </tr>
                <?php endforeach;?>
                </tbody>
            </table>

            <?php endforeach; ?>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">

@endpush
<style>
    .for_numrows #numrows {
        width: 5%;
    }
</style>
@push('scripts')
    <script>
        $('.edit-observation').click(function () {
            $(this).parent().find('.observation-edit-box').show();
        });

        $('.cancel-observation').click(function () {
            $(this).closest('div').hide();
        });

    </script>

    <script src="{{ asset('la-assets/js/tableManager.js') }}"></script>
    <script type="text/javascript">
        // basic usage
        $('.tablemanager').tablemanager({
            firstSort: [[3, 0], [2, 0], [1, 'asc']],
            appendFilterby: false,
            debug: false,
            pagination: true,
            showrows: [5, 10, 20, 50, 100],
            disableFilterBy: []
        });
        // $('.tablemanager').tablemanager();
    </script>
@endpush
