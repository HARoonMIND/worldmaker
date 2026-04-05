@extends("la.layouts.app")

@section("contentheader_title")
    @if(isset($closingDate))
        {{'Edit List'}}
    @else
        {{'Add New List'}}
    @endif
@endsection

@section("main-content")

    @include("maker.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form method="POST" autocomplete="off"
                          action="{{url(config('laraadmin.adminRoute') . '/hr/admin/observationList/observationListSubmit')}}"
                          id='user-add-form' accept-charset="UTF-8">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="name" class="form-control-label">List Name</label>
                            <input type="text"
                                   class="form-control"
                                   name="list_name"
                                   @if(isset($observationList))
                                       value="{{$observationList->list_name}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter List Name"
                                   required="">
                        </div>
                        @if(isset($observationList))
                            <input type="hidden" name="id" value="{{$observationList->id}}">
                        @endif


                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th class="text-center">Observation</th>
                                        <th class="text-center">Remove</th>
                                    </tr>
                                    </thead>
                                    <tbody id="tbody">

									<?php foreach ($assigned_points as $pointId => $pointName){ ?>
                                    <tr id="R<?php echo $pointId;?>">
                                        <td class="row-index text-center">
                                            <input type="text"
                                                   class="form-control"
                                                   name="points[<?php echo $pointId;?>]"
                                                   placeholder="Enter Observation Name"
                                                   value="<?php echo $pointName;?>"
                                                   required="">
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-danger remove"
                                                    type="button">Remove
                                            </button>
                                        </td>
                                    </tr>
									<?php } ?>

                                    </tbody>
                                </table>
                            </div>
                            <button class="btn btn-md btn-primary"
                                    id="addBtn" type="button">
                                Add new
                            </button>
                        </div>


                        <div class="form-group">
                            <label for="active" class="form-control-label">Assign Manager</label>
                            <select name="assigned_managers[]" class="form-control" required="" multiple
                                    style="height: 400px;">
                                @foreach($managers as $key => $value)
                                    <option value="{{$key}}"
                                            @if(in_array($key, $assigned_managers))
                                                selected
                                            @endif
                                    >{{$value}}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                            <button class="btn btn-default pull-right"><a
                                        href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/observationList') }}">Cancel</a>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(function () {
            $("#user-add-form").validate({});
        });
    </script>


    <script>
        $(document).ready(function () {
            var rowIdx = 0;
            $('#addBtn').on('click', function () {

                $('#tbody').append(`<tr id="R${++rowIdx}">
             <td class="row-index text-center">
                 <input type="text"
                       class="form-control"
                       name="other_points[${rowIdx}]"
                       placeholder="Enter Observation Name"
                       required="">
             </td>
              <td class="text-center">
                <button class="btn btn-danger remove"
                  type="button">Remove</button>
                </td>
              </tr>`);
            });

            $('#tbody').on('click', '.remove', function () {
                var child = $(this).closest('tr').nextAll();
                child.each(function () {
                    var id = $(this).attr('id');
                    var idx = $(this).children('.row-index').children('input');
                    var dig = parseInt(id.substring(1));
                    idx.html(`Row ${dig - 1}`);
                    $(this).attr('id', `R${dig - 1}`);
                });

                $(this).closest('tr').remove();
                rowIdx--;
            });
        });
    </script>
@endpush
