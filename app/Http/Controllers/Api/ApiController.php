<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class ApiController extends Controller
{
    //Register API
    public function register(Request $request){

        $data = $request->validate([



            "name" => "required|string",
            "email" => "required|email|unique:users,email",
            "password" => "required|confirmed",
        ]);

        User::create($data);

        return response()->json([
            "status" => true,
            "message" => "user registered successfully"
        ]);



    }


    public function login(Request $request){

        $data = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        $token = auth()->attempt($data);

        if($token){
            return response()->json([
                "status" => true,
                "message" => "user logged in",
                "token" => $token
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "invalid credentials",
                "token" => $token
            ]);
        }

    }



    public function profile(){


        $userdata = auth()->user();


        return response()->json([
            "status" => true,
            "message" => "User data",
            "data" => $userdata
        ]);




    }



    public function refreshToken(){

        $tokenauth()->refresh();

        return response()->json([
            "status" => true,
            "message" => "Refresh token",
            "new_token" => $token
        ]);
    }



    public function logout(){



        auth()->logout;
        return response()->json([
            "status" => true,
            "message" =>"User logged out"
        ]);



    }

}
