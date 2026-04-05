@extends("maker.layouts.app")

@section("contentheader_title", "Observations")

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
            <h3><?php //echo 'List Name- '. $observation['name'];  ?></h3>
            <table class="table w-100 tablemanager observationDataTable"></table>
            <?php foreach ($employeeObservations as $observation): ?>


            <table class="table w-100" id="observationTable" style="margin-top:20px;">
                <thead>
                <tr>
                    <th scope="col">Observations</th>
                    <th scope="col">Points</th>
                </tr>
                </thead>
                <tbody style="background-color: #f7f7f7; color: #696969">
                <?php foreach($observation['points'] as $point):?>
                <tr>
                    <td>
                        <?php echo $point['label'];  ?>
                    </td>

                    <td>
                        <?php echo $point['count'];  ?>

                    </td>
                </tr>
                <?php endforeach;?>

                </tbody>
            </table>


            <table class="table w-100 tablemanager observationDataTable">
                <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Date</th>
                    <th scope="col">Observation Type</th>
                    <th scope="col">Manager Comment</th>
                    <th scope="col">Admin Comment</th>
                    <th scope="col">Appeal</th>
                </tr>
                </thead>
                <tbody style="background-color: #f7f7f7; color: #696969">
                <?php $commentCount = 1;?>
                <?php foreach($observation['comments'] as $comment):

                ?>
                <tr>
                    <td><?php echo $commentCount;  ?></td>
                    <td><?php echo $comment['created_at'];  ?></td>
                    <td><?php echo $observation['points'][$comment['observation_id']]['label'];  ?></td>
                    <td><?php echo $comment['comment'];;  ?></td>
                    <td><?php echo $comment['admin_comment'];;  ?></td>
                    <td>
                        <?php if(!$comment['is_resolved']):?>
                        <button type="button" class="btn btn-primary appeal-button" data-toggle="modal"
                                data-target="#appealModal" appeal-id="<?php echo $comment['id'];  ?>"
                                appeal-date="<?php echo $comment['created_at'];  ?>">
                            Appeal
                        </button>
                        <?php else:?>
                            <?php if($comment['action'] == 'accept'){
                                echo 'Accepted';
                            }else{
                                 echo 'Rejected';
                            }?>
                        <?php endif;?>
                    </td>
                    <?php $commentCount++;?>
                </tr>
                <?php endforeach;?>
                </tbody>
            </table>
            <?php endforeach; ?>

            <?php if($appeal_count ===0 && $employee->is_manager!=1):?>
            <div class="modal fade" id="appealModal" tabindex="-1" role="dialog" aria-labelledby="appealModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="appeal-form"
                                  action="{{url('/hr/student/observationAppealSubmit')}}"
                                  method="POST"
                                  autocomplete="off">
                                <h3 style="margin-top:0">Appeal</h3>
                                <table class="table apeal-form-table w-100">

                                    <tr>
                                        <td>Date</td>
                                        <td class="appeal-date"></td>
                                    </tr>


                                    <tr>
                                        <td colspan="2">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="hidden" name="appeal_id" id="form_appeal_id" value="">
                                            <textarea placeholder="Write your appeal here." required
                                                      name="appeal_comment" rows="5" style="width:100%;"></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <button class="btn btn-primary appeal-submit" type="submit">Submit</button>
                                        </td>
                                    </tr>
                                </table>
                            </form>


                        </div>

                    </div>
                </div>
            </div>
            <?php endif;?>

        </div>
    </div>




    <!-- Modal -->

@endsection
<style>
    .for_numrows #numrows {
        width: 5%;
    }
</style>
@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">

@endpush

@push('scripts')

    <script>


        $(".observationDataTable").on("click", ".appeal-button", function () {

            window.amit = $(this);
            $('#form_appeal_id').val($(this).attr('appeal-id'));
            $('.appeal-date').html($(this).attr('appeal-date'));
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
