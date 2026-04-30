<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Machine;
use App\Models\MachineSession;

class serverControllers extends Controller
{
    public function machineStatus(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Not a json type'], 400);
        }
        $request->validate([
            'esp_type' => 'required',
            'type' => 'required',
            'espid' => 'required',
            'name' => 'required',
            'status' => 'required',
            'store_id' => 'required'
        ]);
        $type = $request->json('type');
        $espType = $request->json('esp_type');
        $espId = $request->json('espid');
        $espName = $request->json('name');
        $status = $request->json('status');
        $storeId = $request->json('store_id');
        try {
            if ($type == "register") {
                $isExist = Machine::where('store_id', $storeId)->where('espid', $espId)->first();
                if ($isExist) {
                    $isExist->update([
                        'status' => $status
                    ]);
                    return response()->json([
                        'message' => 'success',
                        'updated' => "$espId"
                    ], 200);
                } else {
                    Machine::create([
                        'esp_type' => $espType,
                        'espid' => $espId,
                        'name' => $espName,
                        'status' => $status,
                        'store_id' => $storeId
                    ]);
                    return response()->json([
                        'message' => 'success',
                        'created' => "$espId"
                    ], 200);
                }

                return response()->json([
                    'message' => 'error',
                    'cannot create or update' => "$espId"
                ], 401);
            } elseif ($type == "update") {
                Machine::where('espid', $espId)
                    ->where('store_id', $storeId)
                    ->update([
                        'esp_status' => $status
                    ]);
                return response()->json([
                    'message' => 'success',
                    'updated' => "$espId"
                ], 200);
            }
            return response()->json([
                'error' => 'type error'
            ], 401);
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'something wrong',
                'message' => $error->getMessage()
            ], 400);
        }
    }
    public function machineSession(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Not a json type'], 500);
        }
        $request->validate([
            'status' => 'required|in:running,finished,cancelled',
            'espid' => 'required',
            'store_id' => 'required'
        ]);
        $start = $request->json('started_at');
        $end = $request->json('ended_at');
        $status = $request->json('status');
        $espId = $request->json('espid');
        $storeId = $request->json('store_id');
        // $current_state = $request->json('current_state');
        try {
            if ($status == "running") {
                $request->validate([
                    'started_at' => 'sometimes|nullable',
                    'ended_at' => 'sometimes|nullable',
                ]);
                $columnCheck = MachineSession::where('store_id', $storeId)
                    ->where('espid', $espId)->first();
                if ($columnCheck) {
                    $columnCheck->update([
                        'started_at' => $start,
                        'ended_at' => $end,
                        'status' => $status,
                    ]);
                    // $columnCheck->refresh();
                    return response()->json([
                        'success' => 'data updated',
                        'message' => "running"
                    ], 200);
                } else {
                    MachineSession::create([
                        'started_at' => $start,
                        'ended_at' => $end,
                        'status' => $status,
                        'espid' => $espId,
                        'store_id' => $storeId,
                    ]);
                    return response()->json([
                        'success' => 'data created',
                        'message' => "running"
                    ], 200);
                }
            } elseif ($status == "finished") {
                MachineSession::where('store_id', $storeId)
                    ->where('espid', $espId)
                    ->update([
                        'status' => $status
                    ]);
                return response()->json([
                    'success' => 'session updated',
                    'message' => 'finished'
                ], 200);
                
            }
            return response()->json([
                    'message' => 'cancaled'
                ], 401);
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'something wrong',
                'message' => $error->getMessage()
            ], 400);
        }
    }

    public function socketDown(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Not a json type'], 500);
        }
        $request->validate([
            "status" => "required | string",
            "store_id" => "required"
        ]);

        $status = $request->json("status");
        $store_id = $request->json('store_id');
        try {
            Machine::where('store_id', $store_id)->update([
                "esp_status" => $status
            ]);
            
            return response()->json([
                'success' => 'updated status',
                'message' => "Now is $status"
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'Cannot update status',
                'message' => $error->getMessage()
            ], 400);
        }
    }
    public function socketBack(Request $request){
        if (!$request->isJson()) {
            return response()->json(['error' => 'Not a json type'], 500);
        }
        $request->validate([
            "status" => "required | string",
            "store_id" => "required"
        ]);

        $status = $request->json("status");
        $store_id = $request->json('store_id');
        try {
            Machine::where('store_id', $store_id)->update([
                "esp_status" => $status
            ]);
            
            return response()->json([
                'success' => 'updated status',
                'message' => "Now is $status"
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'Cannot update status',
                'message' => $error->getMessage()
            ], 400);
        }
    }

    public function currentStatus($espId, $storeId){
        $session = MachineSession::where('espid', $espId)->where('store_id', $storeId)->value('status');

        return response()->json([
            'session' => $session ?? null
        ]);
    }
}
