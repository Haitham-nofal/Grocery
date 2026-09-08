<?php

namespace App\Traits;

trait ApiJsonTrait{

public function successApiTrait($message,$response,$status=200){
    return response()->json(["message"=>$message,$response],$status);
}
public function errorApiTrait($message,$response=null,$status=404){
    return response()->json(["message"=>$message,$response],$status);
}







}











?>