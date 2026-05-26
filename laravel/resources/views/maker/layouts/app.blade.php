<!DOCTYPE html>
<html lang="en">
@section('htmlheader')
    @include('maker.layouts.partials.htmlheader')
@show
<body class="sidebar-mini layout-fixed" bsurl="{{ url('') }}">
<div class="wrapper">

    @include('maker.layouts.partials.mainheader')

    @include('maker.layouts.partials.sidebar')

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        @if(!isset($no_header))
            @include('maker.layouts.partials.contentheader')
        @endif
        <!-- Main content -->
        <section class="content {{ $no_padding ?? '' }}">
            <!-- Your Page Content Here -->
            @yield('main-content')
        </section><!-- /.content -->
    </div><!-- /.content-wrapper -->
    @include('maker.layouts.partials.footer')

</div><!-- ./wrapper -->
@section('scripts')
    @include('maker.layouts.partials.scripts')
@show
</body>
</html>
