<?php
    interface Payment{
        function pay();
    }

    class AC implements Payment{
        // method overrding
        public function pay(){
            echo "<h1>Payment with ACLEDA QR</h1>";
        }
    }


    class ABA implements Payment{
        // method overrding
        public function pay(){
            echo "<h1>Payment with ABA QR</h1>";
        }
        // if dont make function error
    }

    $ac = new AC();
    $ac->pay();

    $aba = new ABA();
    $aba->pay();
?>