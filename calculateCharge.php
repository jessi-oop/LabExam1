<?php

class CalculateCharge {

    public function calculateCharge($usage) {
        
        if ($usage <=0) {
            return ['success'=>false, 'message'=>'Error calculating charge. Usage must be greater than 0.'];
        }

        if($usage <= 200){
            return ['success'=> true, 'charge'=>10.0]; 
        }

       
        return ['success'=> true, 'charge'=>15.0];  
        
    }
   
}