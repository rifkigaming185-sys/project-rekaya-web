<div class="form-grid">
    <div class="field-group">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="field-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="field-group">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone ?? '') }}">
        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="field-group">
        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>user</option>
            <option value="admin" @selected(old('role', $user->role ?? 'user') === 'admin')>admin</option>
        </select>
        @error('role') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="field-group field-full">
        <label for="address">Address</label>
        <input id="address" name="address" type="text" value="{{ old('address', $user->address ?? '') }}">
        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="field-group field-full">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" @if (! isset($user)) required @endif>
        @if (isset($user)) <small class="field-help">Kosongkan jika tidak ingin mengganti password.</small> @endif
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn admin-btn-primary">Simpan</button>
    <a href="{{ route('admin.users.index') }}" class="btn admin-btn-secondary">Batal</a>
</div>

<style>
    .admin-layout .admin-form-panel { max-width:760px; padding:18px; }
    .admin-layout .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .admin-layout .field-full { grid-column:1/-1; }
    .admin-layout .field-group { display:flex; flex-direction:column; gap:6px; }
    .admin-layout .field-group label { font-size:.82rem; font-weight:700; }
    .admin-layout .field-group input, .admin-layout .field-group select { height:38px; border:1px solid #ced4da; border-radius:4px; padding:7px 9px; background:#fff; }
    .admin-layout .field-help { color:#6c757d; font-size:.75rem; }
    .admin-layout .form-actions { display:flex; gap:8px; margin-top:18px; }
    @media (max-width:767.98px) {
        .admin-layout .form-grid { grid-template-columns:1fr; }
        .admin-layout .field-full { grid-column:auto; }
    }
</style>
