<div class="container mt-5 w-100">
    <h2 class="fw-bold text-center mb-4 text-primary">
        Message Send To Besdong
    </h2>

    <div class="card shadow-lg w-50 m-auto">
        <div class="card-body bg-light">

            <?php
            for ($i = 1; $i <= 10; $i++) {
                $isMe = $i % 2 == 0;
                if ($isMe) {
                    echo "
                    <div class='d-flex justify-content-end mb-2'>
                        <div class='bg-primary text-white p-2 px-3 rounded-4 shadow-sm' style='max-width:70%'>
                            I love you too b sml $i
                        </div>
                    </div>";
                } else {
                    echo "
                    <div class='d-flex justify-content-start mb-2'>
                        <div class='bg-white border p-2 px-3 rounded-4 shadow-sm' style='max-width:70%'>
                            Message #$i: I love you so much o sml
                        </div>
                    </div>";
                }
            }
            ?>

        </div>
    </div>
</div>
<?php
// for loop
    for ($i=0 ;$i<5;$i++){
        echo $i."<br>";
    }
    echo "<hr>";

// while loop
    $j=0;
    while ($j<5){
        echo $j."<br>";
        $j++;
        }
    echo "<hr>";
// do while loop 
    $i=0;
    do{
        echo $i."<br>";
        $i++;
    }while($i<5);

    echo "<hr>";

// foreach loop
    $fruits = ["Apple", "Banana", "Orange"];
    foreach ($fruits as $item){
    echo $item."<br>";
    }


?>