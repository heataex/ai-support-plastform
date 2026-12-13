<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Website;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(): View
    {
        return view('admin.websites.index', [
            'websites' => Website::query()
                ->withCount(['visitors', 'conversations'])
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.websites.form', [
            'website' => new Website,
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedWebsite($request);
        $validated['public_key'] = Str::random(64);

        Website::create($validated);

        return redirect()
            ->route('admin.websites.index')
            ->with('status', 'Đã thêm website và tạo mã kết nối.');
    }

    public function edit(Website $website): View
    {
        return view('admin.websites.form', [
            'website' => $website,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Website $website): RedirectResponse
    {
        $website->update($this->validatedWebsite($request, $website));

        return redirect()
            ->route('admin.websites.index')
            ->with('status', 'Đã cập nhật website.');
    }

    public function destroy(Website $website): RedirectResponse
    {
        if ($website->visitors()->exists() || $website->conversations()->withTrashed()->exists()) {
            return back()->withErrors(['website' => 'Website đã có lịch sử khách hàng hoặc hội thoại; hãy tắt website thay vì xóa.']);
        }

        if ($website->faqs()->exists()) {
            return back()->withErrors(['website' => 'Hãy xóa hoặc chuyển các FAQ của website trước khi xóa website.']);
        }

        $website->delete();

        return redirect()
            ->route('admin.websites.index')
            ->with('status', 'Đã xóa website.');
    }

    /**
     * @return array{name: string, domain: string, is_active: bool}
     */
    private function validatedWebsite(Request $request, ?Website $website = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'domain' => [
                'required',
                'string',
                'max:255',
                Rule::unique('websites', 'domain')->ignore($website?->id),
            ],
            'is_active' => ['required', 'boolean'],
        ], [], [
            'name' => 'tên website',
            'domain' => 'tên miền',
            'is_active' => 'trạng thái',
        ]);
    }
}
