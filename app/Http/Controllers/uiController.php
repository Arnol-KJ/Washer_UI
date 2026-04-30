<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\MachineSession;
use App\Models\Store;

use Illuminate\Http\Request;

class uiController extends Controller
{
    public function showAll($id)
    {
        $Status = Machine::where('store_id', $id)->get();
        $Name = Store::find($id)->value('name');
        $store_phone = Store::find($id)->value('owner_phone');
        $store_location = Store::find($id)->value('location');
        $path = request()->path();
        return view('store', compact('Status', 'Name', 'store_phone', 'store_location', 'path', 'id'));
    }
    
    public function showSession($id, $espId)
    {
        $machineSession = MachineSession::where('store_id', $id)->where('espid', $espId)->get();
        $machineName = Machine::where('espid', $espId)->where('store_id', $id)->get();
        $statusMachine = MachineSession::where('store_id', $id)->where('espid', $espId)->value('status');
        $Name = Store::find($id)->value('name');
        return view('machineSession', compact('machineSession', 'machineName', 'statusMachine','id','espId', 'Name'));
    }

    public function paymentView($id, $espId){
        $Name = Store::find($id)->value('name');
        return view('payment', compact('id', 'espId', 'Name'));
    }

    
}
