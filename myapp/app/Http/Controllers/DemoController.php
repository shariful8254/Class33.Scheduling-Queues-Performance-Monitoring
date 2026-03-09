<?php

namespace App\Http\Controllers;

use App\Jobs\WelcomeEmailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DemoController extends Controller
{
    function demo()
    {

    /*Log::error('this is demo');
      $response=Cache::remember('demo', 6000, function () {
          $request=Http::get('https://jsonplaceholder.typicode.com/posts');
          return response()->json($request->json());

      }) ;

        return $response;*/

     WelcomeEmailJob::dispatch();
     return "Email sent successfully";

      //  $request=Http::get('https://jsonplaceholder.typicode.com/posts');
        //return response()->json($request->json());

     /*  $data = [
         'name' => 'John Doe',
         'age' => 32,
         'color' => 'blue',
         'city'  => 'bangladesh'



       ] ;
       return $data;8*/
    }
}
