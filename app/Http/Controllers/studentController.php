<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\student;
class studentController extends Controller
{
    // public function index()
    // {
    //     return 'hello from controller';
    // }

    // public function aboutUs()
    // {
    //     return 'Do you know who Im I';
    // }

    // public function aboutmine($name,$email )
    // {
    //     return view('ourpage', compact('name', 'email'));
    // }
    //...................................................................
//Using Quary Builder

//Insert Single value in database table 


//     public function addData()
//   {
//     DB::table('student')->insert([
//         'name' => 'Arafat',
//         'email' => 'Arafat@gmail.com',
//         'age' => 26,
//         'date_of_birth' => '1999-12-12',
//         'gender' => 'm',
        
//     ]);

//     return 'Added Successfully';
//   }
  
//Insert Multiple Value in Database Table

 public function addData()
  {
    DB::table('student')->insert([
        [
        'name' => 'Asraf',
        'email' => 'asraf@gmail.com',
        'age' => 29,
        'date_of_birth' => '1996-12-12',
        'gender' => 'm',
        ],
        
        [
        'name' => 'Hafsa',
        'email' => 'hafsa@gmail.com',
        'age' => 24,
        'date_of_birth' => '2000-12-12',
        'gender' => 'f',
        ],
         
        [
        'name' => 'Arafat',
        'email' => 'Arafat@gmail.com',
        'age' => 26,
        'date_of_birth' => '1999-12-12',
        'gender' => 'm',
        ],
         
        [
        'name' => 'IQRI',
        'email' => 'iQRI@gmail.com',
        'age' => 06,
        'date_of_birth' => '2021-12-12',
        'gender' => 'f',
        ],
        [
        'name' => 'Millar',
        'email' => 'miller@gmail.com',
        'age' => 20,
        'date_of_birth' => '2006-12-12',
        'gender' => 'm',
        ],
        [
        'name' => 'Rahul',
        'email' => 'Rahul@gmail.com',
        'age' => 15,
        'date_of_birth' => '2010-12-12',
        'gender' => 'm',
        ]
    ]);

     return 'Added Successfully';
  }
  

//   public function getData(){

//   //get all data From 
//    $items = DB::table('student')->get();
//    return $items;
 
// //get a specific column Data
// //     $items = DB::table('student')
// //    ->where('id',4)
// //    ->get();
// //    return $items;
// //condition 
// //   $items = DB::table('student')
// //    ->where('id','<=',2)
// //    ->get();
// //    return $items;
// //Spacificly get 2 or more column

//   //   $items = DB::table('student')
//   //  ->where('id',4)
//   //  ->orWhere('id',1)
//   //  ->get();
//   //  return $items;

//   }
  
// //Update Data
//   public function updateData(){
//     DB::table('student')->where('id',6)->update([
//       'name'=>'Batller',
//       'email'=>'batller@gmail.com',
//     ]);

//     return 'Updated Successfully';
//   }

//   // Delete Data

//   public function deleteData(){
//     DB::table('student')->where('id',6)->delete();
//        return 'Delete Successfully';  
    
//   // also we can write here "Conditional"
//     //  DB::table('student')->where('id','<=',5)->delete();
//     //  return 'Delete Successfully';
    
//   }   

// Using Eloquent ORM

  //   public function store()
  //   {
  //       $item = new student();

  //       $item->name = "Ismail";
  //       $item->email = "ismail@gmail.com";
  //       $item->age = 30;
  //       $item->date_of_birth = '2006-12-12';
  //       $item->gender = 'm';
  //       $item->save();

  //       return "Saved";
  //   }
   

  // public function fetch(){
  //      $student = [
  //     [
  //       'name' => 'Rahul',
  //       'email' => 'Rahul@gmail.com',
  //       'age' => 15,
  //       'date_of_birth' => '2010-12-12',
  //       'gender' => 'm',
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ],
  //     [
  //       'name' => 'Anika',
  //       'email' => 'anika@gmail.com',
  //       'age' => 16,
  //       'date_of_birth' => '2009-05-20',
  //       'gender' => 'f',
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ],
  //     [
  //       'name' => 'Sakib',
  //       'email' => 'sakib@gmail.com',
  //       'age' => 14,
  //       'date_of_birth' => '2011-01-10',
  //       'gender' => 'm',
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ],
  //  ];

        
  //  return 'Data Inserted';
  // } 

   //.................................................................
   // CRUD
   
  // public function index(Request $request)
  // { 
  //   $student = student::when($request->search,function($query)use($request){
  //     return $query->whereAny([
  //        'name',
  //        'email',
  //        'age',
  //        'date_of_birth',
  //        'gender'
  //     ], $request->search)
  //   })->get();
  //   return view('ourpage', compact('student'));
  // }
  public function index(Request $request)
{
    $student = student::query()
        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('age', 'like', "%{$search}%")
                  ->orWhere('date_of_birth', 'like', "%{$search}%")
                  ->orWhere('gender', 'like', "%{$search}%");
            });
        })
        ->get();

    return view('ourpage', compact('student'));
}

}


