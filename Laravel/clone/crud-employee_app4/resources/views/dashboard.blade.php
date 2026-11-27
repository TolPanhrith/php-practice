<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Management</title>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js" integrity="sha512-nKXmKvJyiGQy343jatQlzDprflyB5c+tKCzGP3Uq67v+lmzfnZUi/ZT+fc6ITZfSC5HhaBKUIvr/nTLCV+7F+Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,Helvetica,sans-serif;
}

body{
    background:#f4f6f9;
}

.container{
    width:90%;
    margin:20px auto;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

button{
    padding:10px 18px;
    border:none;
    cursor:pointer;
    border-radius:5px;
    font-size:15px;
}

.add-btn{
    background:#0d6efd;
    color:#fff;
}

.add-btn:hover{
    background:#0b5ed7;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}

table th,
table td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

table th{
    background:#0d6efd;
    color:#fff;
}

table tr:nth-child(even){
    background:#f8f9fa;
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
    width:420px;
    background:#fff;
    border-radius:8px;
    padding:20px;
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.close{
    font-size:24px;
    cursor:pointer;
}

.form-group{
    margin-bottom:12px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

.form-group input,
.form-group select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    outline:none;
}

.form-group input:focus,
.form-group select:focus{
    border-color:#0d6efd;
}

.form-footer{
    text-align:right;
    margin-top:15px;
}

.save-btn{
    background:#198754;
    color:white;
}

.cancel-btn{
    background:#dc3545;
    color:white;
    margin-right:5px;
}
.message-success{
    background-color: rgb(165, 243, 165);
    color: green;
    text-align: center;
    padding-block: 5px;
    margin-bottom: 10px;
}
.btn{
    padding: 5px 10px ;
    font-size: 17px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
.btn.edit{
    background-color: rgb(242, 242, 0);
}
.btn.delete{
    background-color: crimson;
}
small{
    color: red;
    margin-bottom: 7px;
    font-size: 14px
}
</style>

</head>
<body>

<div class="container">
    <a style="background:#0b5ed7;color:white;margin-bottom:15px;"
    href="{{ route('employees.export.csv') }}"
    class="top"
>
    Export CSV
</a>
<a href="{{ route('employees.export.pdf') }}" class="btn edit"> Export PDF</a>
    <div class="top">
        <h2>Employee Management</h2>

        <button class="add-btn" onclick="openModal()">
            Add Employee
        </button>
    </div>
    @if(session('success'))
        <p class="message-success">{{session('success')}}</p>
    @endif

    {{-- <form class="form-search" method="GET" action="{{ route('employees.index') }}">
    <input class="input-search" type="text" name="search" placeholder="search name">
    
    <select class="select-search" name="position" id="">
        <option value="">All Position</option>
        <option value="Manager">Manager</option>
        <option value="Accountant">Accountant</option>
        <option value="Developer">Developer</option>
        <option value="HR">HR</option>
        <option value="Cashier">Cashier</option>
    </select>
    
    <select class="select-search" name="status" id="">
        <option value="">All Status</option>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>
    
    <button class="btn-search" type="submit">search</button>
</form> --}}

{{-- form --}}

<form class="form-search" method="GET" action="{{ route('employees.index') }}">
    <input value="{{ request('search') }}" class="input-search" type="text" name="search" placeholder="search name">
    <select class="select-search" name="position" id="">
        <option value="">All Position</option>
        <option {{ request('position') == 'Manager' ? 'selected' : '' }} value="Manager">Manager</option>
        <option {{ request('position') == 'Accountant' ? 'selected' : '' }} value="Accountant">Accountant</option>
        <option {{ request('position') == 'Developer' ? 'selected' : '' }} value="Developer">Developer</option>
        <option {{ request('position') == 'HR' ? 'selected' : '' }} value="HR">HR</option>
        <option {{ request('position') == 'Cashier' ? 'selected' : '' }} value="Cashier">Cashier</option>
    </select>
    <select class="select-search" name="status" id="">
        <option value="">All Status</option>
        <option {{ request('status') == 'Active' ? 'selected' : '' }} value="Active">Active</option>
        <option {{ request('status') == 'Inactive' ? 'selected' : '' }} value="Inactive">Inactive</option>
    </select>
    <button class="btn-search" type="submit">search</button>
    <a href="{{ route('employees.index') }}" class="btn-search" type="reset">reset</a>
</form>


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="employeeTable">
            @forelse ($employees as $emp)
            <tr>
                <td>{{$emp->id}}</td>
                <td>{{$emp->name}}</td>
                <td>{{$emp->gender}}</td>
                <td>{{$emp->position}}</td>
                <td>${{$emp->salary}}</td>
                <td>{{$emp->status}}</td>
                <td style="display: flex; justify-content: center; gap: 10px">
                    <button onclick="editModal(
                        {{$emp->id}},
                        '{{$emp->name}}',
                        '{{$emp->gender}}',
                        '{{$emp->position}}',
                        '{{$emp->salary}}',
                        '{{$emp->status}}'
                    )" class="edit btn">edit</button>

                    <form action="/employees/{{$emp->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn delete" onclick="return confirm('Do you want to delete it?')" type="submit">Delete</button>
                    </form>
                </td>
                
            </tr>
            @empty
            <tr>
                <td colspan="6">No Avialable Data</td>
            </tr>
            @endforelse
        </tbody>

    </table>
    
    <div class="" style="margin-top: 10px;">
        {{$employees->links()}}
    </div>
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
            @error('name')
            <small>{{$message}}</small>
            @enderror

            <div class="form-group">
                <label>Gender</label>
                <select id="gender"  name="gender">
                    <option>Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
            @error('gender')
            <small>{{$message}}</small>
            @enderror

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
            @error('position')
            <small>{{$message}}</small>
            @enderror

            <div class="form-group">
                <label>Salary</label>
                <input id="salary" name="salary" type="number" placeholder="Enter salary">
            </div>
            @error('salary')
            <small>{{$message}}</small>
            @enderror

            <div class="form-group">
                <label>Status</label>
                <select  id="status" name="status">
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
            @error('status')
            <small>{{$message}}</small>
            @enderror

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

const modal = document.getElementById("employeeModal");

function openModal(){
    modal.style.display="flex";
}

function closeModal(){
    modal.style.display="none";
}

window.onclick=function(e){
    if(e.target==modal){
        closeModal();
    }
}

function editModal(id,name,gender,position,salary,status){
    modal.style.display="flex";
    document.getElementById('name').value = name;
    document.getElementById('gender').value = gender;
    document.getElementById('position').value = position;
    document.getElementById('salary').value = salary;
    document.getElementById('status').value = status;
    document.getElementById('form').action="/employees/"+id;
    document.getElementById('form') = `<input type="hidden" name="method_" value='PUT' >`
}


</script>

</body>
</html>