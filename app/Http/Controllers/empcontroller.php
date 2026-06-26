<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\dept_model;
use App\Models\report_head_model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class empcontroller extends Controller
{
    

    public function store(Request $request)
{
   
     $lastUser = User::orderBy('id', 'desc')->first();

if ($lastUser) {
    $empCode = (int)$lastUser->Emp_code + 1;
} else {
    $empCode = 1001;
}

$report_head_validate=DB::table('report_head_models')
->where('id',$request->Reporting_head)
->where('Dept_id',$request->Dept_id)
->first();
if(!$report_head_validate){
    return response()->json(['message'=>'selected report heads does not to the selected department'],400);
}

$emailExits=User::where('Email_id',$request->Email_id)->exists();
if($emailExits){
    return response()->json(['message'=>'Email already registered'],409);
}


    $user = User::create([
    'Emp_name'       => $request->Emp_name,
    'Emp_code'       => $empCode,
    'Dept_id'        => $request->Dept_id,
    'Reporting_head' => $request->Reporting_head,
    'Gender'         => $request->Gender,
    'Email_id'       => $request->Email_id,
    'Password'       => Hash::make($request->Password),
]);
  return response()->json([
    'status' => true,
    'message' => 'Employee Registered Successfully',
    'employee_code' => $empCode,
    'data' => $user
], 201);
}

   
    public function index()
    {
        return response()->json(User::all());
    }

    
    public function departments()
    {
        return dept_model::all();
    }

   
    public function reportHeads($dept_id)
    {
        return  report_head_model::where ('dept_id',$dept_id)->get();
        
    }

    
    public function login(Request $request)
    {
        $request->validate([
            'Email_id' => 'required|email',
            'Password' => 'required'
        ]);

        $user = User::where('Email_id', $request->Email_id)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email not found'
            ], 404);
        }

        if (!Hash::check($request->Password, $user->Password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid password'
            ], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => $user
        ]);
    }
}