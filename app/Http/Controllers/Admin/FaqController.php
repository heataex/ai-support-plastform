<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Website;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faqs.index', [
            'faqs' => Faq::query()
                ->with('website')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', [
            'faq' => new Faq,
            'websites' => Website::query()->orderBy('name')->get(),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Faq::create($this->validatedFaq($request));

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'Đã thêm câu hỏi thường gặp.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', [
            'faq' => $faq,
            'websites' => Website::query()->orderBy('name')->get(),
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validatedFaq($request));

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'Đã cập nhật câu hỏi thường gặp.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'Đã xóa câu hỏi thường gặp.');
    }

    /**
     * @return array{website_id: int|null, question: string, answer: string, keywords: string|null, is_active: bool}
     */
    private function validatedFaq(Request $request): array
    {
        return $request->validate([
            'website_id' => ['nullable', 'integer', 'exists:websites,id'],
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:10000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ], [], [
            'website_id' => 'website áp dụng',
            'question' => 'câu hỏi',
            'answer' => 'câu trả lời',
            'keywords' => 'từ khóa',
            'is_active' => 'trạng thái',
        ]);
    }
}
