@extends("layouts.app")

@section("page_title", "Report Incident")
@section("breadcrumb", "Report New")

@section("content")
<div class="form-header">
    <a href="{{ route("incidents.index") }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Back to Incidents
    </a>
    <h2>Report New Incident</h2>
    <p class="text-muted">Submit a cybersecurity incident report</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-form">
            <form method="POST" action="{{ route("incidents.store") }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group-modern">
                    <label for="title">Incident Title *</label>
                    <input type="text" class="form-control-modern @error("title") is-invalid @enderror" id="title" name="title" value="{{ old("title") }}" placeholder="Brief description of the incident" required>
                    @error("title") <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="category">Category *</label>
                            <select class="form-control-modern @error("category") is-invalid @enderror" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="phishing" {{ old("category") == "phishing" ? "selected" : "" }}>Phishing</option>
                                <option value="malware" {{ old("category") == "malware" ? "selected" : "" }}>Malware</option>
                                <option value="ransomware" {{ old("category") == "ransomware" ? "selected" : "" }}>Ransomware</option>
                                <option value="unauthorized_access" {{ old("category") == "unauthorized_access" ? "selected" : "" }}>Unauthorized Access</option>
                                <option value="data_breach" {{ old("category") == "data_breach" ? "selected" : "" }}>Data Breach</option>
                                <option value="insider_threat" {{ old("category") == "insider_threat" ? "selected" : "" }}>Insider Threat</option>
                                <option value="dos_ddos" {{ old("category") == "dos_ddos" ? "selected" : "" }}>DoS/DDoS</option>
                                <option value="other" {{ old("category") == "other" ? "selected" : "" }}>Other</option>
                            </select>
                            @error("category") <span class="error-text">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="priority">Priority *</label>
                            <select class="form-control-modern @error("priority") is-invalid @enderror" id="priority" name="priority" required>
                                <option value="">Select Priority</option>
                                <option value="low" {{ old("priority") == "low" ? "selected" : "" }}>Low - Informational</option>
                                <option value="medium" {{ old("priority") == "medium" ? "selected" : "" }}>Medium - Attention Required</option>
                                <option value="high" {{ old("priority") == "high" ? "selected" : "" }}>High - Urgent</option>
                                <option value="critical" {{ old("priority") == "critical" ? "selected" : "" }}>Critical - Immediate Action</option>
                            </select>
                            @error("priority") <span class="error-text">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group-modern">
                    <label for="description">Description *</label>
                    <textarea class="form-control-modern @error("description") is-invalid @enderror" id="description" name="description" rows="6" placeholder="Provide detailed information about the incident..." required>{{ old("description") }}</textarea>
                    @error("description") <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group-modern">
                    <label for="evidence">Evidence (Optional)</label>
                    <div class="file-upload" id="fileUpload">
                        <input type="file" class="file-input @error("evidence") is-invalid @enderror" id="evidence" name="evidence" accept=".jpg,.jpeg,.png,.pdf" onchange="updateFileName(this)">
                        <div class="file-content">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span class="file-text">Drag and drop or click to upload</span>
                            <span class="file-hint">JPG, PNG, PDF - Max 10MB</span>
                        </div>
                    </div>
                    @error("evidence") <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send"></i>
                        Submit Report
                    </button>
                    <a href="{{ route("incidents.index") }}" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-tips">
            <h5><i class="bi bi-lightbulb me-2"></i>Reporting Tips</h5>
            <ul>
                <li>Provide as much detail as possible</li>
                <li>Include dates and times when the incident occurred</li>
                <li>Attach screenshots or logs if available</li>
                <li>Describe any unusual behavior you noticed</li>
                <li>Include affected systems or users if known</li>
            </ul>
        </div>
    </div>
</div>

<style>
.form-header { margin-bottom: 32px; }
.back-btn { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.5); text-decoration: none; font-size: 14px; margin-bottom: 16px; transition: color 0.3s ease; }
.back-btn:hover { color: #00d9ff; }
.form-header h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.form-header p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.card-form { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 32px; }
.form-group-modern { margin-bottom: 24px; }
.form-group-modern label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 10px; color: rgba(255,255,255,0.9); }
.form-control-modern { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 14px 18px; color: #ffffff; font-size: 15px; transition: all 0.3s ease; }
.form-control-modern:focus { outline: none; border-color: #00d9ff; box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1); }
.form-control-modern::placeholder { color: rgba(255,255,255,0.3); }
.form-control-modern.is-invalid { border-color: #ff4757; }
textarea.form-control-modern { resize: vertical; min-height: 150px; }
.error-text { color: #ff4757; font-size: 12px; margin-top: 6px; display: block; }
.file-upload { background: rgba(255,255,255,0.03); border: 2px dashed rgba(255,255,255,0.1); border-radius: 12px; padding: 32px; text-align: center; cursor: pointer; transition: all 0.3s ease; }
.file-upload:hover { border-color: #00d9ff; background: rgba(0, 217, 255, 0.05); }
.file-input { display: none; }
.file-content i { font-size: 40px; color: rgba(255,255,255,0.3); margin-bottom: 12px; display: block; }
.file-text { display: block; color: rgba(255,255,255,0.7); font-size: 14px; margin-bottom: 4px; }
.file-hint { display: block; color: rgba(255,255,255,0.4); font-size: 12px; }
.form-actions { display: flex; gap: 16px; margin-top: 32px; }
.btn-submit { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 12px; padding: 14px 32px; font-size: 15px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); }
.btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 14px 32px; font-size: 15px; color: rgba(255,255,255,0.7); text-decoration: none; display: flex; align-items: center; transition: all 0.3s ease; }
.btn-cancel:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
.card-tips { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 24px; }
.card-tips h5 { font-size: 16px; font-weight: 600; margin-bottom: 16px; display: flex; align-items: center; color: #00d9ff; }
.card-tips ul { list-style: none; padding: 0; margin: 0; }
.card-tips li { padding: 10px 0; color: rgba(255,255,255,0.6); font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; gap: 10px; }
.card-tips li:last-child { border-bottom: none; }
.card-tips li::before { content: ""; width: 6px; height: 6px; background: #00d9ff; border-radius: 50%; }
</style>

<script>
function updateFileName(input) {
    const fileText = input.parentElement.querySelector(".file-text");
    if (input.files.length > 0) {
        fileText.textContent = input.files[0].name;
    } else {
        fileText.textContent = "Drag and drop or click to upload";
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.file-upload').forEach(function(wrapper) {
        wrapper.addEventListener('click', function() {
            const fileInput = this.querySelector('.file-input');
            if (fileInput) {
                fileInput.click();
            }
        });
    });
});
</script>
@endsection
