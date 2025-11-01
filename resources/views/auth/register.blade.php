<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
</head>
<body>
    <!-- <form action="{{ route('register') }}" method="post"> -->
    <form id="register_form" method="post">
        @csrf
        <div class="mb-3">
            <label for="userName" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" id="userName" placeholder="John Doe">
        </div>
        <div class="mb-3">
            <label for="userEmail" class="form-label">Email address</label>
            <input type="text" name="email" class="form-control" id="userEmail" placeholder="johndoe@example.com">
        </div>
        <div class="mb-3">
            <label for="userPassword" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="userPassword" placeholder="Your Password">
        </div>
        <div class="mb-3">
            <label for="userPassword" class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password">
        </div>
        <div class="mb-3">
            <label for="userRole" class="form-label">Role</label>
            <select name="role" class="form-control" id="userRole">
                <option value="Admin">Admin</option>
                <option value="User">User</option>
            </select>
        </div>
        <!-- <button type="submit" class="btn btn-primary">SUBMIT</button> -->
        <input type="button" class="btn btn-primary" id="register_btn" value="SUBMTI">
    </form>

    <script>
        $(document).ready(function() {
            $('#register_btn').on('click', function(e) {
                e.preventDefault();

                var formData = new FormData($('#register_form')[0]);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: "{{ route('register') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(result) {
                        console.log('data', result);
                        if(result.response === 'success') {
                            alert('Registeration Successfull');
                            $('#register_form')[0].reset();
                            window.location.href = '{{ route("login") }}'
                        } else{
                            console.log('something went wrong' + result.message);
                            alert('Registeration failed: ' + result.message);
                        }
                    },
                    error: function(xhr) {
                        let response = xhr.responseJSON;

                        if(response && response.error) {
                            let message = Object.values(response.error).flat().join('\n');
                            alert("Validattion error: \n" + message);
                        } else{
                            alert("An unexpected error occurred.");
                        }
                    }
                })
            })
        })
    </script>
</body>
</html>