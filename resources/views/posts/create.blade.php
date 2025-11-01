<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Entries</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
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
        </div>
    </nav>

    <!-- <h1>Welcome, {{ Auth::user()->name }} (User)</h1> -->
    
    <!-- <form method="POST" action="{{ route('posts.store') }}"> -->
    <form id="user_form">
        @csrf
        <div class="mb-3">
            <label for="inputName" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" id="inputName">
        </div>
        <div class="mb-3">
            <label for="inputEmail" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="inputEmail">
        </div>
        <div class="mb-3">
            <label for="inputNumber" class="form-label">Number</label>
            <input type="text" name="number" class="form-control" id="inputNumber">
        </div>
        <div class="mb-3">
            <label for="inputAddress" class="form-label">Address</label>
            <input type="text" name="address" class="form-control" id="inputAddress">
        </div>

        <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
        <input type="button" class="btn btn-primary" id="user_btn" value="SUBMTI">
    </form>
    <script>
        $(document).ready(function() {
            $('#user_btn').on('click', function(e) {
                e.preventDefault();

                var formData = new FormData($('#user_form')[0]);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: "{{ route('posts.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(result) {
                        console.log('data', result);
                        if(result.response === 'success') {
                            alert('Entry Created Successfull');
                            $('#user_form')[0].reset();
                            window.location.href = '{{ route("posts.index") }}';
                        } else{
                            console.log('something went wrong' + result.message);
                            alert('Entry Creation failed');
                        }
                    },
                    error: function(xhr, status, error) {
                        let response = xhr.responseJSON;

                        if(response && response.error) {
                            let message = Object.values(response.error).flat().join('\n');
                            alert("Validattion error: \n" + message);
                        } else{
                            alert("Validation Error: " + xhr.status + " " + error);
                        }
                    }
                })
            })
        })
    </script>
</body>
</html>