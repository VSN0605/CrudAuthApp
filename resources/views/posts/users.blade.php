<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">  
        <div class="container-fluid">
           
            @if(Auth::user()->role == 'user')
         
                <a class="navbar-brand" href="{{ route('user.dashboard') }}">Dashboard</a>
         
            @else
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Dashboard</a>
         
            @endif 
      
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            @if(Auth::user()->role == 'admin')
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="{{ route('posts.index') }}">Created Entries</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="{{ route('posts.users') }}">Users Entries</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('posts.create') }}">Create Entries</a>
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </nav>

    <h3> All Current Users </h3>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Created At</th>
                <th scope="col">Updated At</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr id="row_{{ $user->id }}">
                    <th scope="row">{{ $user->id }}</th>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->created_at }}</td>
                    <td>{{ $user->updated_at }}</td>
                    <td>
                        <a href="{{ route('posts.edituser', $user) }}">
                            <button class="btn btn-success">UPDATE</button>
                        </a>
                            <button class="btn btn-danger delete-user-btn" data-id="{{ $user->id }}">DELETE</button>
                    </td>
                </tr>
            @endforeach
         </tbody>
    </table>

    <script>
         $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // for deleting user
            $('.delete-user-btn').on('click', function () {

let id = $(this).data('id');
if(confirm("Are you sure to delete this user?")) {
    $.ajax({
        url: "/users/" + id,
        type: "POST",
        data: {_method: 'DELETE'},
        success: function (res) {
            alert(res.message);
            $("#row_" + id).remove();
        },
        error: function (xhr) {
            alert("Something went wrong");
            console.log(xhr.responseText);
        }
    });
}

});
        });
    </script>

</body>
</html>