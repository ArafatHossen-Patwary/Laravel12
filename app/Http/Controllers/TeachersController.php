<?php

namespace App\Http\Controllers;

use App\Models\Teachers;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    public function index(){
        return Teachers::all();
    }

    public function add(){
        $item = new Teachers();
        $item->name="Test Name";
        $item->save();

        return 'Added Successfully';
    }
    
    public function show($id){
        $item = Teachers::findOrFail($id);
        
        return $item;
    }
     
    public function update($id){
        $item = Teachers::findOrFail($id);
        $item->name='Update teacher';
        $item->update();

        return 'Update Successfully';
    }
    
     public function Delete($id){
        $item = Teachers::findOrFail($id);
        $item->name='Delete  teacher';
        $item->update();

        return 'Delete Successfully';
    }

}
 