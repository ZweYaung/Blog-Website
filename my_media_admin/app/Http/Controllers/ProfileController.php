<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    //direct admin home page
    public function index(){
        $id = Auth::user()->id;

        $userInfo = User::select('id','email','name','address','phone','gender')->where('id',$id)->first();

        // dd($userInfo->toArray());
        return view('admin.profile.index',compact('userInfo'));
    }

    //update admin account
    public function update(Request $request){
        $userData = $this->getUserInfo($request);

         $validator = $this->userValidationCheck($request);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        User::where('id',Auth::user()->id)
            ->update($userData);
        return back()->with(['updateSuccess'=>'Admin account updated!']);
    }

    //direct to change password page
    public function changePasswordPage(){
        return view('admin.profile.changePassword');
    }

    //change password
    public function changePassword(Request $request){
        $validator = $this->passwordValidation($request);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $oldPassword = Auth::user()->password;

        if(Hash::check($request->oldPassword, $oldPassword)){
            User::where('id',Auth::user()->id)
            ->update([
                'password' => Hash::make($request->newPassword)
            ]);
            return redirect()->route('dashboard');
        }else{
            return back()->with(['fail'=>'Invalid old password!']);
        }

    }

    //password validation
    private function passwordValidation($request){
        return $validation = Validator::make($request->all(),
        [
            'oldPassword' => 'required|',
            'newPassword' => 'required|min:8',
            'confirmPassword' => 'required|same:newPassword'
        ]);
    }

    //get user info
    private function getUserInfo($request){
        return [
            'name' => $request->adminName,
            'email' => $request->adminEmail,
            'phone' => $request->adminPhone,
            'address' => $request->adminAddress,
            'gender' => $request->adminGender
        ];
    }

    //user validation check
    private function userValidationCheck($request){
       $validation = Validator::make($request->all(), [
            'adminName' => 'required',
            'adminEmail' => 'required',
        ]);

        return $validation;
    }
}
