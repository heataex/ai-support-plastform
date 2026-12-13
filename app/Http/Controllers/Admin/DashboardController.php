<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\User;
use App\Models\Website;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.index', [
            'staffCount' => User::query()->where('role', 'staff')->count(),
            'adminCount' => User::query()->where('role', 'admin')->count(),
            'websiteCount' => Website::query()->count(),
            'activeWebsiteCount' => Website::query()->where('is_active', true)->count(),
            'faqCount' => Faq::query()->count(),
            'activeFaqCount' => Faq::query()->where('is_active', true)->count(),
        ]);
    }
}
