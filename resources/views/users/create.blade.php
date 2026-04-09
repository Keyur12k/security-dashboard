@extends("layouts.app")

@section("page_title", "Create User")

@section("content")
<div class="page-header">
    <a href="{{ route("admin.users.index") }}" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Users
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-form">
            <h3 class="form-title"><i class="bi bi-person-plus"></i> Create New User</h3>
            <form method="POST" action="{{ route("admin.users.store") }}">
                @csrf
                <div class="form-group-modern">
                    <label for="name">Full Name *</label>
                    <input type="text" class="form-control-modern @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter full name" required minlength="3" maxlength="255">
                    @error('name')
                        <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group-modern">
                    <label for="email">Email Address *</label>
                    <input type="email" class="form-control-modern @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Enter email address" required maxlength="255">
                    @error('email')
                        <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group-modern">
                    <label for="password">Password *</label>
                    <input type="password" class="form-control-modern @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter password (min 8 characters)" required minlength="8">
                    @error('password')
                        <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="role">Role *</label>
                            <select class="form-control-modern @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="status">Status *</label>
                            <select class="form-control-modern @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="blocked" {{ old('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
                            </select>
                            @error('status')
                                <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle"></i> Create User
                    </button>
                    <a href="{{ route("admin.users.index") }}" class="btn-cancel">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push("styles")
<style>
.page-header { margin-bottom: 24px; }
.back-btn { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.5); text-decoration: none; font-size: 14px; transition: color 0.3s ease; }
.back-btn:hover { color: #00d9ff; }
.card-form { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 32px; }
.form-title { font-size: 20px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; color: #ffffff; }
.form-title i { color: #00d9ff; }
.form-group-modern { margin-bottom: 20px; }
.form-group-modern label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; color: rgba(255,255,255,0.9); }
.form-control-modern { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 14px 16px; color: #ffffff; font-size: 14px; transition: all 0.3s ease; }
.form-control-modern:focus { outline: none; border-color: #00d9ff; box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1); }
.form-control-modern::placeholder { color: rgba(255,255,255,0.3); }
.form-control-modern.is-invalid { border-color: #ff4757 !important; background: rgba(255, 71, 87, 0.1) !important; }
.error-text { color: #ff4757; font-size: 12px; margin-top: 6px; display: block; }
.error-text i { margin-right: 4px; }
.error-text-dynamic { color: #ff4757; font-size: 12px; margin-top: 6px; display: block; }
.error-text-dynamic i { margin-right: 4px; }
.form-actions { display: flex; gap: 16px; margin-top: 32px; }
.btn-submit { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 12px; padding: 14px 28px; font-size: 14px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); }
.btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 14px 28px; font-size: 14px; color: rgba(255,255,255,0.7); text-decoration: none; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-cancel:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
</style>
@endpush

@push("scripts")
<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form[action='{{ route("admin.users.store") }}']");
    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const roleSelect = document.getElementById("role");
    const statusSelect = document.getElementById("status");

    function showError(input, message) {
        input.classList.add("is-invalid");
        let errorDiv = input.parentElement.querySelector(".error-text-dynamic");
        if (!errorDiv) {
            errorDiv = document.createElement("span");
            errorDiv.className = "error-text-dynamic";
            errorDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> ';
            input.parentElement.appendChild(errorDiv);
        }
        errorDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> ' + message;
    }

    function clearError(input) {
        input.classList.remove("is-invalid");
        const errorDiv = input.parentElement.querySelector(".error-text-dynamic");
        if (errorDiv) errorDiv.remove();
    }

    function validateName() {
        const value = nameInput.value.trim();
        if (!value) {
            showError(nameInput, "Full name is required");
            return false;
        }
        if (value.length < 3) {
            showError(nameInput, "Name must be at least 3 characters");
            return false;
        }
        if (value.length > 255) {
            showError(nameInput, "Name cannot exceed 255 characters");
            return false;
        }
        clearError(nameInput);
        return true;
    }

    function validateEmail() {
        const value = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!value) {
            showError(emailInput, "Email address is required");
            return false;
        }
        if (!emailRegex.test(value)) {
            showError(emailInput, "Please enter a valid email address");
            return false;
        }
        clearError(emailInput);
        return true;
    }

    function validatePassword() {
        const value = passwordInput.value;
        if (!value) {
            showError(passwordInput, "Password is required");
            return false;
        }
        if (value.length < 8) {
            showError(passwordInput, "Password must be at least 8 characters");
            return false;
        }
        if (value.length > 20) {
            showError(passwordInput, "Password cannot exceed 20 characters");
            return false;
        }
        clearError(passwordInput);
        return true;
    }

    function validateRole() {
        const value = roleSelect.value;
        if (!value) {
            showError(roleSelect, "Please select a role");
            return false;
        }
        clearError(roleSelect);
        return true;
    }

    function validateStatus() {
        const value = statusSelect.value;
        if (!value) {
            showError(statusSelect, "Please select a status");
            return false;
        }
        clearError(statusSelect);
        return true;
    }

    nameInput.addEventListener("input", validateName);
    nameInput.addEventListener("blur", validateName);
    emailInput.addEventListener("input", validateEmail);
    emailInput.addEventListener("blur", validateEmail);
    passwordInput.addEventListener("input", validatePassword);
    passwordInput.addEventListener("blur", validatePassword);
    roleSelect.addEventListener("change", validateRole);
    statusSelect.addEventListener("change", validateStatus);

    form.addEventListener("submit", function(e) {
        const isNameValid = validateName();
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        const isRoleValid = validateRole();
        const isStatusValid = validateStatus();

        if (!isNameValid || !isEmailValid || !isPasswordValid || !isRoleValid || !isStatusValid) {
            e.preventDefault();
            const firstError = form.querySelector(".is-invalid");
            if (firstError) firstError.focus();
        }
    });
});
</script>
@endpush
@endsection
