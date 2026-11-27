<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>

    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f4f4;
    padding:30px;
}

.container{
    max-width:1000px;
    margin:auto;
    background:#fff;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.add-btn,
.save-btn,
.cancel-btn{
    padding:10px 20px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    color:#fff;
}

.add-btn,
.save-btn{
    background:#28a745;
}

.cancel-btn{
    background:#dc3545;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

table th{
    background:#007bff;
    color:#fff;
}

.modal{
    display:none;
    position:fixed;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.5);
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:#fff;
    width:400px;
    border-radius:8px;
    padding:20px;
    animation:show .3s;
}

@keyframes show{
    from{
        transform:scale(.8);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.close{
    font-size:28px;
    cursor:pointer;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
}

.form-group input,
.form-group select{
    width:100%;
    padding:10px;
}

.form-footer{
    display:flex;
    justify-content:flex-end;
    gap:10px;
}
.success{
    background-color: green;
    padding:10px 20px;
    border:none;
    border-radius:5px;
    color:white;
    margin:15px 0;
    width: 250px;
    height: 36px;
}
.edit{
    background: #007bff;
    padding: 5px
}
</style>
</head>
<body>

<div class="container">

    <div class="top">
        <h2>Employee Management</h2>

        <button class="add-btn" onclick="openModal()">
            Add Employee
        </button>
    </div>

    @if(session('success'))
    <div class="success">
        <p class="message-success">{{ session('success') }}</p>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Status</th>
                <th>action</th>
            </tr>
        </thead>

        <tbody id="employeeTable">
            @forelse ($employees as $emp)
                <tr>
                    <td>{{ $emp->id }}</td>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->gender }}</td>
                    <td>{{ $emp->position }}</td>
                    <td>${{ $emp->salary }}</td>
                    <td>{{ $emp->status }}</td>
                    <td> 
                        <button onclick="editModal(
                                '{{$emp->id}}',
                                '{{$emp->name}}',
                                '{{$emp->gender}}',
                                '{{$emp->position}}',
                                '{{$emp->salary}}',
                                '{{$emp->status}}'
                            )" 
                            class="edit">edit</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No Available Data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

<!-- Modal -->

<div class="modal" id="employeeModal">

    <div class="modal-content">

        <div class="modal-header">
            <h3>Add Employee</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>

        <form id="form" method="POST" action="{{ route('employees.store') }}">
            @csrf
            <div class="form-group">
                <label>Name</label>
                <input id="name" name="name" type="text" placeholder="Enter name">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select id="gender" name="gender">
                    <option>Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Position</label>
                <select id="position" name="position">
                    <option>Select Position</option>
                    <option>Manager</option>
                    <option>Developer</option>
                    <option>Accountant</option>
                    <option>HR</option>
                    <option>Cashier</option>
                </select>
            </div>

            <div class="form-group">
                <label>Salary</label>
                <input id="salary" name="salary" type="number" placeholder="Enter salary">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select id="status" name="status">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>

            <div class="form-footer">
                <button type="button" class="cancel-btn" onclick="closeModal()">
                    Cancel
                </button>

                <button type="submit" class="save-btn">
                    Save
                </button>
            </div>

        </form>

    </div>

</div>

<script>

// const modal = document.getElementById('employeeModal');

// function openModal(){
//     modal.style.display = 'flex';
// }

// function closeModal(){
//     modal.style.display = 'none';
// }

// window.onclick = function(e){
//     if(e.target == modal){
//         closeModal();
//     }
// }

// // setTimeout(function() => {
// //     document.querySelector('.success')?.remove();
// // }, 3000);


// function editModel(id,name,gender,position,salary,status){
//     modal.style.display = 'flex';
//     document.getElementById('name').value = name;
//     document.getElementById('gender').value = gender;
//     document.getElementById('position').value = position;
//     document.getElementById('salary').value = salary;
//     document.getElementById('status').value = status;
//     document.getElementById('form').action="/employee/"+id;
//     document.getElementById('form') = `<input type="hidden" name="_method" value='PUT' >`
// }




const modal = document.getElementById('employeeModal');


// Open Add Employee modal
function openModal(){
    modal.style.display = 'flex';

    // Change title back to Add Employee
    document.querySelector('.modal-header h3').innerText = "Add Employee";

    // Reset form action to store
    document.getElementById('form').action = "{{ route('employees.store') }}";

    // Remove old PUT method if exists
    let method = document.querySelector('input[name="_method"]');
    if(method){
        method.remove();
    }

    // Clear input fields
    document.getElementById('name').value = "";
    document.getElementById('gender').value = "";
    document.getElementById('position').value = "";
    document.getElementById('salary').value = "";
    document.getElementById('status').value = "Active";
}


// Close modal
function closeModal(){
    modal.style.display = 'none';
}


// Close modal when click outside
window.onclick = function(e){
    if(e.target == modal){
        closeModal();
    }
}



// Remove success message after 3 seconds
setTimeout(() => {
    document.querySelector('.success')?.remove();
}, 3000);




// ===============================
// EDIT EMPLOYEE FUNCTION
// ===============================
// IMPORTANT:
// Your button calls editModal()
// So function name MUST be editModal
//
function editModal(id, name, gender, position, salary, status){

    // Show modal
    modal.style.display = 'flex';


    // Change modal title
    document.querySelector('.modal-header h3').innerText = "Edit Employee";


    // Put old data into input fields
    document.getElementById('name').value = name;

    document.getElementById('gender').value = gender;

    document.getElementById('position').value = position;

    document.getElementById('salary').value = salary;

    document.getElementById('status').value = status;



    // Change form action to update route
    // Resource route:
    // PUT /employees/{id}
    document.getElementById('form').action = "/employees/" + id;



    // Add Laravel PUT method
    // HTML forms only support GET and POST
    // Laravel uses hidden _method for PUT
    let oldMethod = document.querySelector('input[name="_method"]');

    // Prevent duplicate PUT input
    if(!oldMethod){

        document.getElementById('form').insertAdjacentHTML(
            'beforeend',
            '<input type="hidden" name="_method" value="PUT">'
        );

    }

}



</script>

</body>
</html>