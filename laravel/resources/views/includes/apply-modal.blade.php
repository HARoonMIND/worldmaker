<!-- Shared Apply Job Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="applyModalLabel">
                    <i class="fas fa-paper-plane me-2" style="color: #368ba2;"></i>Apply for {{ $job->title }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="jobApplyForm" action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    @php
                        // Get student profile data
                        $user = auth()->user();
                        if (!$user) {
                            $user = auth()->guard('student')->user();
                        }
                        if (!$user) {
                            $user = auth()->guard('main')->user();
                        }
                        
                        $studentProfile = null;
                        if ($user) {
                            $studentProfile = \App\Models\StudentProfile::where('user_id', $user->id)->first();
                        }
                        
                        $hasResume = $studentProfile && $studentProfile->resume;
                        $resumeUrl = $hasResume ? '/laravel/storage/app/public/' . $studentProfile->resume : null;
                    @endphp
                    
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fullName" name="full_name" value="{{ $currentUser->name ?? $user->name ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $currentUser->email ?? $user->email ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Cover Letter <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Tell the employer why you're interested in this position and why you'd be a good fit." required></textarea>
                    </div>
                    
                    @if($hasResume)
                        <div class="mb-3">
                            <label class="form-label">Current Resume</label>
                            <div class="alert alert-info d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="fas fa-file-pdf me-2"></i>
                                    <span>Resume already uploaded</span>
                                    <br>
                                    <small class="text-muted">This resume will be used for your application</small>
                                </div>
                                <div>
                                    <a href="{{ $resumeUrl }}" target="_blank" class="btn btn-sm btn-outline-primary me-2">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                    <a href="{{ $resumeUrl }}" download class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                </div>
                            </div>
                            
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="replaceResume" onchange="toggleResumeUpload()">
                                <label class="form-check-label" for="replaceResume">
                                    Replace with a different resume
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-3" id="newResumeSection" style="display: none;">
                            <label for="cv" class="form-label">Upload New Resume</label>
                            <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx">
                            <div class="form-text text-muted">
                                Accepted formats: PDF, DOC, DOCX. Maximum file size: 5MB.
                            </div>
                        </div>
                    @else
                        <div class="mb-3">
                            <label for="cv" class="form-label">Upload CV/Resume <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                            <div class="form-text text-muted">
                                Accepted formats: PDF, DOC, DOCX. Maximum file size: 5MB.
                            </div>
                        </div>
                    @endif
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="{{ route('terms.conditions') }}" target="_blank">Terms and Conditions</a> and understand that my information will be shared with the employer.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background: #368ba2; border-color: #368ba2;">
                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Toggle resume upload section
function toggleResumeUpload() {
    const checkbox = document.getElementById('replaceResume');
    const newResumeSection = document.getElementById('newResumeSection');
    const cvInput = document.getElementById('cv');
    
    if (checkbox.checked) {
        newResumeSection.style.display = 'block';
        cvInput.required = true;
    } else {
        newResumeSection.style.display = 'none';
        cvInput.required = false;
        cvInput.value = ''; // Clear file input
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Handle file input validation
    const cvInput = document.getElementById('cv');
    if (cvInput) {
        cvInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Check file size (5MB)
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    alert('File size must be less than 5MB');
                    e.target.value = '';
                    return;
                }
                
                // Check file type
                const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please upload a PDF, DOC, or DOCX file');
                    e.target.value = '';
                    return;
                }
            }
        });
    }
    
    // Handle AJAX form submission
    const applyForm = document.getElementById('jobApplyForm');
    if (applyForm) {
        applyForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            
            // Create FormData for file upload
            const formData = new FormData(this);
            
            // Submit via AJAX
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    // Handle 302 redirect as success
                    if (response.status === 302 || response.redirected) {
                        console.log('Detected redirect, treating as success');
                        return { success: true, message: 'Application submitted successfully!' };
                    }
                    // Handle 200 OK as success
                    else if (response.status === 200) {
                        return { success: true, message: 'Application submitted successfully!' };
                    } else {
                        // Return error response
                        console.log('Unexpected response status:', response.status);
                        return response.text().then(text => {
                            return { success: false, message: 'Failed to submit application. Please try again.' };
                        });
                    }
                }
            })
            .then(data => {
                if (data.success) {
                    // Show success message
                    showAlert('success', data.message || 'Application submitted successfully!');
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('applyModal'));
                    if (modal) {
                        modal.hide();
                    }
                    
                    // Reset form
                    this.reset();
                    
                    // Reload page after a short delay to show updated UI
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    // Show error message
                    showAlert('error', data.message || 'Failed to submit application. Please try again.');
                }
            })
            .catch(error => {
                console.error('Application submission error:', error);
                console.error('Error details:', error.message);
                console.error('Error response:', error.response);
                
                // Try to get more detailed error message
                let errorMessage = 'Failed to submit application. Please try again.';
                if (error.response) {
                    errorMessage = 'Server error: ' + error.response.status;
                } else if (error.message) {
                    errorMessage = 'Network error: ' + error.message;
                }
                
                showAlert('error', errorMessage);
            })
            .finally(() => {
                // Restore button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Helper function to show alerts
    function showAlert(type, message) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.apply-toast-alert');
        existingAlerts.forEach(alert => alert.remove());

        // Map type to Bootstrap class and styles
        const styles = {
            success: { bg: '#28a745', icon: '&#10004;', border: '#1e7e34' },
            error:   { bg: '#dc3545', icon: '&#10008;', border: '#bd2130' },
            warning: { bg: '#ffc107', icon: '&#9888;',  border: '#e0a800' },
            info:    { bg: '#17a2b8', icon: '&#8505;',  border: '#117a8b' },
        };

        const style = styles[type] || styles.info;

        const alertDiv = document.createElement('div');
        alertDiv.className = 'apply-toast-alert';
        alertDiv.style.cssText = `
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 99999;
            min-width: 320px;
            max-width: 420px;
            background: ${style.bg};
            color: #fff;
            border: 1px solid ${style.border};
            border-radius: 8px;
            padding: 16px 20px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.25);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            animation: slideIn 0.3s ease;
        `;

        alertDiv.innerHTML = `
            <span style="font-size:20px;">${style.icon}</span>
            <span style="flex:1;">${message}</span>
            <button onclick="this.parentNode.remove()" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;line-height:1;">&times;</button>
        `;

        // Add slide-in animation
        if (!document.getElementById('apply-toast-style')) {
            const styleTag = document.createElement('style');
            styleTag.id = 'apply-toast-style';
            styleTag.innerHTML = `@keyframes slideIn { from { opacity:0; transform: translateX(60px); } to { opacity:1; transform: translateX(0); } }`;
            document.head.appendChild(styleTag);
        }

        document.body.appendChild(alertDiv);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.style.animation = 'none';
                alertDiv.style.opacity = '0';
                alertDiv.style.transition = 'opacity 0.3s';
                setTimeout(() => alertDiv.remove(), 300);
            }
        }, 5000);
    }
});
</script>
@endpush
