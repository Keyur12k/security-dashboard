@extends("layouts.app")

@section("page_title", "Edit User")

@section("content")
<div class="page-header">
    <a href="{{ route("admin.users.index") }}" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Users
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-form">
            <h3 class="form-title"><i class="bi bi-person-edit"></i> Edit User</h3>
            <form method="POST" action="{{ route("admin.users.update", $user) }}">
                @csrf
                @method("PUT")
                <div class="form-group-modern">
                    <label for="name">Full Name *</label>
                    <input type="text" class="form-control-modern @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Enter full name" required>
                    @error('name')
                        <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group-modern">
                    <label for="email">Email Address *</label>
                    <input type="email" class="form-control-modern @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Enter email address" required>
                    @error('email')
                        <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="role">Role *</label>
                            <select class="form-control-modern @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="user" {{ old('role', $user->getRoleNames()->first()) == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role', $user->getRoleNames()->first()) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="super_admin" {{ old('role', $user->getRoleNames()->first()) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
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
                                <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="blocked" {{ old('status', $user->status) == 'blocked' ? 'selected' : '' }}>Blocked</option>
                            </select>
                            @error('status')
                                <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle"></i> Update User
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
.form-actions { display: flex; gap: 16px; margin-top: 32px; }
.btn-submit { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 12px; padding: 14px 28px; font-size: 14px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); }
.btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 14px 28px; font-size: 14px; color: rgba(255,255,255,0.7); text-decoration: none; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-cancel:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
</style>
@endpush
@endsection
