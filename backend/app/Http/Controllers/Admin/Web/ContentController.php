<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminInputProcessor;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    /**
     * List all records for a managed resource.
     */
    public function index(string $resource): View
    {
        $config = AdminInputProcessor::config($resource);
        $query = $config['model']::query();

        if ($resource === 'universities') {
            $query->with('destination');
        }

        if ($resource === 'courses') {
            $query->with('destinations');
        }

        return view('admin.content.index', array_merge(AdminInputProcessor::viewConfig($resource), [
            'records' => $query->orderBy($config['orderBy'])->get(),
        ]));
    }

    /**
     * Show the create form for a managed resource.
     */
    public function create(string $resource): View
    {
        return view('admin.content.form', $this->formViewData($resource));
    }

    /**
     * Store a new record for a managed resource.
     */
    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = AdminInputProcessor::config($resource);
        $data = $this->validateInput($request, $resource);
        $destinationIds = $data['destinations'] ?? null;
        unset($data['destinations']);

        $record = $config['model']::query()->create($data);

        if ($resource === 'courses') {
            $record->destinations()->sync(AdminInputProcessor::orderedDestinationIds($destinationIds ?? []));
        }

        return redirect()->route('admin.content.index', $resource)
            ->with('status', 'Record created.');
    }

    /**
     * Show the edit form for a managed resource.
     */
    public function edit(string $resource, string $record): View
    {
        $model = $this->findRecord($resource, $record);

        return view('admin.content.form', $this->formViewData($resource, $model));
    }

    /**
     * Update a record for a managed resource.
     */
    public function update(Request $request, string $resource, string $record): RedirectResponse
    {
        $model = $this->findRecord($resource, $record);
        $data = $this->validateInput($request, $resource, true, $model->getKey());

        if ($resource === 'users') {
            $role = (string) ($data['role'] ?? $model->role);

            if ($model->is($request->user('web')) && $role !== User::ROLE_ADMIN) {
                return back()->withErrors(['role' => 'You cannot remove your own administrator role.'])->withInput();
            }

            if ($model->isAdmin() && $role !== User::ROLE_ADMIN && User::query()->admins()->count() <= 1) {
                return back()->withErrors(['role' => 'At least one administrator must remain.'])->withInput();
            }
        }

        $destinationIds = $data['destinations'] ?? null;
        unset($data['destinations']);

        $model->update($data);

        if ($resource === 'courses') {
            $model->destinations()->sync(AdminInputProcessor::orderedDestinationIds($destinationIds ?? []));
        }

        return redirect()->route('admin.content.index', $resource)
            ->with('status', 'Record updated.');
    }

    /**
     * Delete a record for a managed resource.
     */
    public function destroy(Request $request, string $resource, string $record): RedirectResponse
    {
        $model = $this->findRecord($resource, $record);

        if ($resource === 'users') {
            if ($model->is($request->user('web'))) {
                return back()->withErrors(['email' => 'You cannot delete your own account.']);
            }

            if ($model->isAdmin() && User::query()->admins()->count() <= 1) {
                return back()->withErrors(['email' => 'At least one administrator must remain.']);
            }
        }

        if ($resource === 'destinations') {
            $model->courses()->detach();
        }

        if ($resource === 'courses') {
            $model->destinations()->detach();
        }

        $model->delete();

        return redirect()->route('admin.content.index', $resource)
            ->with('status', 'Record deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formViewData(string $resource, ?Model $record = null): array
    {
        return array_merge(AdminInputProcessor::viewConfig($resource), [
            'record' => $record,
            'options' => [
                'destinations' => Destination::query()->orderBy('name')->get(),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateInput(Request $request, string $resource, bool $updating = false, mixed $ignore = null): array
    {
        $config = AdminInputProcessor::config($resource);

        AdminInputProcessor::normalizeRequest($request, $config['jsonFields'], $config['imageFields']);

        return AdminInputProcessor::prepareData(
            $request->validate(AdminInputProcessor::rules($resource, $updating, $ignore)),
            $resource,
            $updating,
        );
    }

    private function findRecord(string $resource, string $record): Model
    {
        $config = AdminInputProcessor::config($resource);
        $modelClass = $config['model'];

        if ($resource === 'universities') {
            return $modelClass::query()->with('destination')->findOrFail((int) $record);
        }

        if ($resource === 'courses') {
            return $modelClass::query()->with('destinations')->findOrFail((int) $record);
        }

        return $modelClass::query()->findOrFail((int) $record);
    }
}
