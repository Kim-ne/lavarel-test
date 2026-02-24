<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use GuzzleHttp\Client;
use Throwable;

class TestApiController extends Controller
{
    function index()
    {
        try{
            $client = new Client(['base_uri' => 'http://localhost:8000/api/']);
            $response = $client->get('posts');
            // ktra trạng thái
            if ($response->getStatusCode() == 200) {
                $string_data = (string) $response->getBody();
                $data = json_decode($string_data);

            }else{ 
                return 'api loi';
            }
        }catch (Throwable $e){
            return $e->getMessage();
        }
       
    }
    function store($id)
    {
        try{
            $client = new Client(['base_uri' => 'http://localhost:8000/api/']);
            $response = $client->post('posts/create',[
                'form_params' =>[
                    'name' => ['vi' => 'a', 'en' => 'b'],
                    'content' => ['vi' => 'aa', 'en' => 'bb'],
                ]
            ]);
            // ktra trạng thái
            if ($response->getStatusCode() == 201) {
                $string_data = (string) $response->getBody();
                $data = json_decode($string_data);

            }else{
                return 'api loi';
            }
        }catch (Throwable $e){
            return $e->getMessage();
        }
    }

}
