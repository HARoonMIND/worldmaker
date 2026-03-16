@extends("hr.layouts.app")

@section("contentheader_title")
    {{ $category->name ?? 'Companies' }}
@endsection

@section("main-content")
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{ $category->name ?? 'Companies' }}</h3>
                    <a href="{{ url('/hr/employee/dashboard') }}" class="btn btn-default btn-sm pull-right">
                        <i class="fa fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
                <div class="box-body">
                    @if($companies->count() > 0)
                        <div class="row">
                            @foreach($companies as $company)
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="skull-member-card skull-company">
                                        <div class="img">
                                            <img decoding="async" src="{{ $company['logo'] ?? asset('la-assets/img/company.png') }}"
                                                 onerror="this.src='{{ asset('la-assets/img/company.png') }}'">
                                        </div>
                                        <div class="skull-infos">la-assets/img/avatar.png</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($companies->hasPages())
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="pull-right">
                                        {{ $companies->links() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> No companies found in this category.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
.skull-member-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.skull-member-card:hover {
    transform: translateY(-5px);
}

.skull-member-card .img {
    height: 200px;
    overflow: hidden;
}

.skull-member-card .img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.skull-infos {
    padding: 20px;
}

.skull-name h3 {
    margin: 0 0 10px 0;
    font-size: 18px;
    font-weight: bold;
    color: #333;
}

.skull-name h4 {
    margin: 5px 0;
    font-size: 14px;
    color: #666;
}

.skull-text {
    margin: 15px 0;
    color: #777;
    font-size: 14px;
    line-height: 1.4;
    min-height: 60px;
}

.skull-stats {
    list-style: none;
    padding: 0;
    margin: 15px 0;
    display: flex;
    justify-content: space-between;
}

.skull-stats li {
    text-align: center;
    flex: 1;
}

.skull-stats li h3 {
    margin: 0;
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

.skull-stats li h4 {
    margin: 5px 0 0 0;
    font-size: 12px;
    color: #999;
    text-transform: uppercase;
}

.skull-links {
    text-align: center;
    margin-top: 15px;
}

.skull-links .view {
    background: #007cba;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.skull-links .view:hover {
    background: #005a87;
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.modal-toggle').on('click', function() {
        var profileData = $(this).data('profile');
        // Handle HTML-encoded data
        if (typeof profileData === 'string') {
            profileData = JSON.parse(profileData.replace(/&quot;/g, '"'));
        }
        if(profileData && profileData.data) {
            var data = profileData.data;
            var modalHtml = `
                <div class="modal fade" id="companyModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">${data.name || 'Company Details'}</h4>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="${data.logo || '{{ asset("la-assets/img/avatar.png") }}'"
                                             class="img-responsive" style="max-width: 100%;">
                                    </div>
                                    <div class="col-md-8">
                                        <h4>Information</h4>
                                        <p><strong>Email:</strong> ${data.email || 'N/A'}</p>
                                        <p><strong>Telephone:</strong> ${data.telephone || 'N/A'}</p>
                                        <p><strong>Timing:</strong> ${data.opening_time || 'N/A'} - ${data.closing_time || 'N/A'}</p>
                                        <p><strong>Phone:</strong> ${data.mobile || 'N/A'}</p>
                                        <p><strong>Address:</strong> ${data.address || 'N/A'}, ${data.city || 'N/A'}, ${data.pin || 'N/A'}</p>
                                        <p><strong>Working Days:</strong> Monday - Saturday</p>
                                        ${data.website ? `<p><strong>Website:</strong> <a href="${data.website}" target="_blank">${data.website}</a></p>` : ''}
                                        ${data.overview ? `<p><strong>Overview:</strong><br>${data.overview}</p>` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            $('#companyModal').remove();
            
            // Add new modal to body and show it
            $('body').append(modalHtml);
            $('#companyModal').modal('show');
        }
    });
    
    // Clean up modal when hidden
    $(document).on('hidden.bs.modal', '#companyModal', function () {
        $(this).remove();
    });
});
</script>
@endpush
