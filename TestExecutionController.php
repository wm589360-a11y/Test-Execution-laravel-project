<?php

namespace App\Http\Controllers;

use App\Enums\ExecutionPriority;
use App\Enums\ExecutionStatus;
use App\Http\Requests\StoreTestExecutionRequest;
use App\Http\Requests\UpdateTestExecutionRequest;
use App\Models\TestExecution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestExecutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = ExecutionStatus::tryFrom($request->string('status')->toString());

        $testExecutions = TestExecution::query()
            ->search($search)
            ->withStatus($status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusCounts = TestExecution::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('test-executions.index', [
            'testExecutions' => $testExecutions,
            'statusCounts' => $statusCounts,
            'statuses' => ExecutionStatus::cases(),
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('test-executions.create', [
            'testExecution' => new TestExecution,
            'statuses' => ExecutionStatus::cases(),
            'priorities' => ExecutionPriority::cases(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTestExecutionRequest $request): RedirectResponse
    {
        $testExecution = TestExecution::create($request->validated());

        return redirect()
            ->route('test-executions.show', $testExecution)
            ->with('success', 'Test execution created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TestExecution $testExecution): View
    {
        return view('test-executions.show', [
            'testExecution' => $testExecution,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TestExecution $testExecution): View
    {
        return view('test-executions.edit', [
            'testExecution' => $testExecution,
            'statuses' => ExecutionStatus::cases(),
            'priorities' => ExecutionPriority::cases(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTestExecutionRequest $request, TestExecution $testExecution): RedirectResponse
    {
        $testExecution->update($request->validated());

        return redirect()
            ->route('test-executions.show', $testExecution)
            ->with('success', 'Test execution updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TestExecution $testExecution): RedirectResponse
    {
        $testExecution->delete();

        return redirect()
            ->route('test-executions.index')
            ->with('success', 'Test execution deleted successfully.');
    }
}
