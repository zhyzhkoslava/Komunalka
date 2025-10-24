<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMeterRequest;
use App\Http\Requests\UpdateMeterRequest;
use App\Models\Meter;
use Illuminate\Http\JsonResponse;

class MeterController extends Controller
{
    public function index(): JsonResponse
    {
        $meters = Meter::withCount('readings')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $meters,
        ]);
    }

    public function store(StoreMeterRequest $request): JsonResponse
    {
        $meter = Meter::create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Лічильник створено успішно.',
            'data'   => $meter,
        ], 201);
    }

    public function show(Meter $meter): JsonResponse
    {
        $meter->load('readings');

        return response()->json([
            'status' => 'success',
            'data'   => $meter,
        ]);
    }

    public function update(UpdateMeterRequest $request, Meter $meter): JsonResponse
    {
        $meter->update($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Лічильник оновлено.',
            'data'    => $meter,
        ]);
    }

    public function destroy(Meter $meter): JsonResponse
    {
        $meter->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Лічильник видалено.',
        ]);
    }
}
