<?php

class calculateTotalBill{
    public function calculateTotalBill($usage, $charge, $consumer_type) {
        if ($usage <= 0 || $charge <= 0){
            return ['success'=>false, 'message'=>'Error. Usage and charge must have a value and greater than 0.'];
        }

        if($consumer_type === ""){
            return ['success'=> false, 'message'=> 'Error. Customer type is null.'];
        }

        $total = $usage * $charge;

        if ($consumer_type === "Residential") {
            return ['success'=> true, 'total'=> $total];
        }

        if($consumer_type === "Commercial") {
            $total += 500;
            return ['success'=> true, 'total'=> $total];
        }

        return ['success'=> false, 'message'=> 'Error calculating total'];
    }
}



