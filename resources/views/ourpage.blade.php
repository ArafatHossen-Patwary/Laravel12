
@extends('layouts.app')

@section('styles')
<style>

.container{
    max-width:1200px;
    margin:30px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.search{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.search input{
    flex:1;
    padding:10px;
}

.search button{
    padding:10px 20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
}

thead{
    background:#007bff;
    color:white;
}

footer{
    background:#333;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:30px;
}

</style>
@endsection


@section('content')

<div class="container">

    <h2>Students</h2>
    <form action={{ URL('our-page') }} method="GET">

     <div class="search">
        <input type="text" placeholder="Search" id="search" name="search">
        <button type="submit">Search</button>
    </div>

    </form>
    

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
        </thead>
    <tbody>
       @foreach ($student as $student )
        <tr>
           <td> {{ $student->id }}</td>
           <td> {{ $student->name }}</td>
           <td> {{ $student->email }}</td>
           <td> {{ $student->age }}</td>
           <td> {{ $student->date_of_birth }}</td>
           <td> {{ $student->gender }}</td>
            <td>
             <a href="#" class="editBatton">Edit</a>
             <a href="#" class="deleteButton">Delete</a>
            </td>

        </tr>
           
       @endforeach

    </tbody>
        
    </table>

</div>

@endsection