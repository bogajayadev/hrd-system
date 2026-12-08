<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// REST API karyawan: /api/employees
class EmployeeController extends Controller
{
    public function __construct(private EmployeeService $service) {}

    // GET /api/employees?skip=0&limit=100
    public function index(Request $request): JsonResponse
    {
        $skip = max(0, (int) $request->query('skip', 0));
        $limit = max(1, (int) $request->query('limit', 100));

        // Tanpa pembungkus "data", sama seperti response FastAPI (list)
        return response()->json(
            EmployeeResource::collection($this->service->getAll($skip, $limit))->resolve()
        );
    }

    // POST /api/employees
    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        $employee = $this->service->create($request->validated());

        return response()->json((new EmployeeResource($employee))->resolve(), 201);
    }

    // GET /api/employees/{id}
    public function show(int $employee): JsonResponse
    {
        $found = $this->service->findById($employee);

        abort_if($found === null, 404, 'Employee not found');

        return response()->json((new EmployeeResource($found))->resolve());
    }

    // PUT/PATCH /api/employees/{id}
    public function update(UpdateEmployeeRequest $request, int $employee): JsonResponse
    {
        $updated = $this->service->update($employee, $request->validated());

        abort_if($updated === null, 404, 'Employee not found');

        return response()->json((new EmployeeResource($updated))->resolve());
    }

    // DELETE /api/employees/{id}
    public function destroy(int $employee): JsonResponse
    {
        abort_unless($this->service->delete($employee), 404, 'Employee not found');

        return response()->json(null, 204);
    }
}
