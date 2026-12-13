<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use App\Models\Website;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StaffController extends Controller
{
    private const ROLES = [
        'staff' => 'Nhân viên',
        'admin' => 'Quản trị viên',
    ];

    public function index(): View
    {
        return view('admin.staff.index', [
            'staffMembers' => User::query()
                ->orderBy('role')
                ->orderBy('name')
                ->paginate(15),
            'roles' => self::ROLES,
        ]);
    }

    public function create(): View
    {
        return view('admin.staff.form', [
            'staff' => new User,
            'roles' => self::ROLES,
            'websites' => Website::query()->orderBy('name')->get(),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'website_id' => ['nullable', 'integer', 'exists:websites,id'],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], [
            'name' => 'họ tên',
            'email' => 'địa chỉ email',
            'website_id' => 'website',
            'role' => 'vai trò',
            'password' => 'mật khẩu',
        ]);

        $staff = User::create($validated);
        $staff->forceFill(['email_verified_at' => now()])->save();

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Đã tạo tài khoản nhân viên.');
    }

    public function edit(User $staff): View
    {
        return view('admin.staff.form', [
            'staff' => $staff,
            'roles' => self::ROLES,
            'websites' => Website::query()->orderBy('name')->get(),
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'website_id' => ['nullable', 'integer', 'exists:websites,id'],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], [], [
            'name' => 'họ tên',
            'email' => 'địa chỉ email',
            'website_id' => 'website',
            'role' => 'vai trò',
            'password' => 'mật khẩu',
        ]);

        if ($staff->isAdmin() && $validated['role'] !== 'admin' && User::query()->where('role', 'admin')->count() <= 1) {
            return back()
                ->withErrors(['role' => 'Không thể hạ quyền quản trị viên cuối cùng.'])
                ->withInput();
        }

        $staff->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ]);

        if (array_key_exists('website_id', $validated)) {
            $staff->website_id = $validated['website_id'];
        }

        if (! empty($validated['password'])) {
            $staff->password = $validated['password'];
        }

        $staff->save();

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Đã cập nhật tài khoản.');
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        if ($request->user()->is($staff)) {
            return back()->withErrors(['staff' => 'Bạn không thể xóa tài khoản đang sử dụng.']);
        }

        if (Conversation::withTrashed()->where('customer_id', $staff->id)->exists()) {
            return back()->withErrors(['staff' => 'Tài khoản đang gắn với lịch sử hội thoại và không thể xóa.']);
        }

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('status', 'Đã xóa tài khoản.');
    }
}
