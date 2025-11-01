<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>All Users</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            @if(Auth::user()->role == 'admin')
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Dashboard</a>
            @else
                <a class="navbar-brand" href="{{ route('user.dashboard') }}">Dashboard</a>
            @endif
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('posts.index') }}">Created Entries</a>
                    </li>
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="{{ route('posts.users') }}">Users Entries</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('posts.create') }}">Create Entries</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <h3>Welcome, {{ Auth::user()->name }} ({{strtoupper(Auth::user()->role)}})</h3>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Number</th>
                <th scope="col">Address</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                <tr id="row_{{ $post->id }}">
                    <th scope="row">{{ $post->id }}</th>
                    <td>{{ $post->name }}</td>
                    <td>{{ $post->email }}</td>
                    <td>{{ $post->number }}</td>
                    <td>{{ $post->address }}</td>
                    <td>
                        @if(Auth::user()->role == 'admin')
                        <a href="{{ route('posts.edit', $post) }}">
                            <button class="btn btn-success">UPDATE</button>
                        </a>
                        
                            <button data-id="{{ $post->id }}" class="btn btn-danger delete-btn">DELETE</button>
                       
                        @endif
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

            $(".delete-btn").on("click", function() {
                var postId = $(this).data("id");

                if(confirm("Are you sure you want to delete this " + postId + " entry?")) {
                    $.ajax({
                        url: "/posts/" + postId,
                        type: "POST",
                        data: {
                            _method: "DELETE"
                        },
                        success: function(response) {
                            if(response.status === "success") {
                                $("#row_" + postId).remove();
                                alert(response.message);
                            } else {
                                alert("Delete failed.");
                            }
                        },
                        error: function() {
                            alert("Something went wrong while deleting entry");
                        }
                    });
                }
            });

            // for deleting user
            // $('.delete-user-btn').on('click', function () {

            //     let id = $(this).data('id');
            //     if(confirm("Are you sure to delete this user?")) {
            //         $.ajax({
            //             url: "/users/" + id,
            //             type: "POST",
            //             data: {_method: 'DELETE'},
            //             success: function (res) {
            //                 alert(res.message);
            //                 $("#row_" + id).remove();
            //             },
            //             error: function (xhr) {
            //                 alert("Something went wrong");
            //                 console.log(xhr.responseText);
            //             }
            //         });
            //     }

            // });

        });
    </script>
</body>
</html>