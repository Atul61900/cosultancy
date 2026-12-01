<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    private const STATUSES = ['submitted', 'under_review', 'accepted', 'rejected', 'withdrawn'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $applications = Application::query()
            ->with('user:id,name,email')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('course_slug', 'like', "%{$search}%")
                        ->orWhere('university_slug', 'like', "%{$search}%")
                        ->orWhere('destination_slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.applications.index', [
            'applications' => $applications,
            'statuses' => self::STATUSES,
            'filters' => ['search' => $search, 'status' => $status],
        ]);
    }

    public function show(Application $application): View
    {
        $application->load('user:id,name,email');

        return view('admin.applications.show', [
            'application' => $application,
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        $application->update($request->payload());

        return redirect()->route('admin.applications.show', $application)
            ->with('status', 'Application status updated.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('status', 'Application deleted.');
    }
}
