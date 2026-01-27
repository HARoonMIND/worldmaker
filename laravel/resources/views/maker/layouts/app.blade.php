<!DOCTYPE html>
<html lang="en">
@section('htmlheader')
    @include('hr.layouts.partials.htmlheader')
@show
<body class="skin-white fixed" bsurl="{{ url('') }}">
<div class="wrapper">

    @include('hr.layouts.partials.mainheader')

    @include('hr.layouts.partials.sidebar')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        @if(!isset($no_header))
            @include('hr.layouts.partials.contentheader')
        @endif
        <!-- Main content -->
        <section class="content {{ $no_padding or '' }}">
            <!-- Your Page Content Here -->
            @yield('main-content')
        </section><!-- /.content -->
    </div><!-- /.content-wrapper -->
    @include('hr.layouts.partials.footer')

</div><!-- ./wrapper -->
@section('scripts')
    @include('hr.layouts.partials.scripts')
@show
</body>
</html>
