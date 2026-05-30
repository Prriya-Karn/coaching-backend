<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// view exist or not 
use Illuminate\Support\Facades\View;


class UserController extends Controller
{
    public function getUser($name)
    {
        return view('user', ['MyName' => $name]);
    }



    function adminLogin(){
        if(View::exists('admin.sign')){
            return view('admin.sign'); 
        }else{
             echo "No Found";
        }
        
    }

    function adminUser($id){
        return view('admin.user',['userId' => $id]);
    }

    function superAdminData($name){
        $message = "hello priya";
        $arr = ["abc",'djfaklj','kdjfalkjal'];
        return view('superadmin.data',[ 'message' => $message,  'name' => $name, 'arr' => $arr]);
    }

    function superAdminStuName($name){
        return view('superadmin.stuname',['StuName'=>$name]);
    }
}   


