<?php
    $employees = [
        [
            "name" => "Sok Visal",
            "age"  => 20 ,
            "skill"=> "spring Boot",
            "position" => "Backend Developer",
            "salary" => 500,
            "address" => "Phnom Penh"
        ],
        [
        'name' => 'Chan Nika',
        'age' => 20,
        'skill' => 'React TS',
        'position' => 'Frontend Developer',
        'salary' => 500,
        'address' => 'Phnom Penh'
    ],
    [
        'name' => 'Keo Vuthy',
        'age' => 25,
        'skill' => 'UX UI',
        'position' => 'UX UI Designer',
        'salary' => 700,
        'address' => 'Phnom Penh'
    ],
    [
        'name' => 'Cheng Sopheak',
        'age' => 28,
        'skill' => 'Database',
        'position' => 'Database Analyst',
        'salary' => 3000,
        'address' => 'Kandal'
    ]

];
    function DisplayEmp($emp){
        foreach($emp as $item){
            echo "
                <tr>
            <td>{$item['name']}</td>
            <td>{$item['age']}</td>
            <td>{$item['skill']}</td>
            <td>{$item['position']}</td>
            <td>{$item['salary']}</td>
            <td>{$item['address']}</td>
            <td>
                <button class='btn btn-warning btn-sm'>
                    <i class='fa fa-edit'></i>
                </button>

                <button class='btn btn-danger btn-sm'>
                    <i class='fa fa-trash'></i>
                </button>
            </td>
        </tr>
            
            ";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    >
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Employee Management</h2>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Skill</th>
                        <th>Position</th>
                        <th>Salary</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="employee-table">
                    <?php DisplayEmp($employees); ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>