<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
</head>
<body>
    <h1>EDIT ENTRY ID {{ $post->id }}</h1>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li style="color: red;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

        <form id="update_form">
        @csrf
       
        <div class="mb-3">
            <label for="inputName" class="form-label">Name</label>
            <input type="text" value="{{ old('name', $post->name) }}" name="name" class="form-control" id="inputName">
        </div>
        <div class="mb-3">
            <label for="inputEmail" class="form-label">Email</label>
            <input type="email" value="{{ old('email', $post->email) }}" name="email" class="form-control" id="inputEmail1">
        </div>
        <div class="mb-3">
            <label for="inputNumber" class="form-label">Number</label>
            <input type="text" value="{{ old('number', $post->number) }}" name="number" class="form-control" id="inputNumber">
        </div>
        <div class="mb-3">
            <label for="inputNumber" class="form-label">Address</label>
            <input type="text" value="{{ old('address', $post->address) }}" name="address" class="form-control" id="inputNumber">
        </div>

        <!-- <button type="submit" class="btn btn-primary">UPDATE</button> -->
         <input type="button" id="update_btn" class="btn btn-success" value="UPDATE">

    </form>

    <script>

            $(document).ready(function() {
                $("#update_btn").on("click", function(e) {
                    e.preventDefault();

                    var formData = $('#update_form').serialize();

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: "{{ route('posts.update', $post->id) }}",
                        type: 'PUT',
                        data: formData,
                        success: function(result) {
                            if(result.response === 'success') {
                                alert('Entry updated successfully');
                                $("#update_form")[0].reset();
                                window.location.href = "{{ route('posts.index') }}";
                            } else{
                                alert('Something went wrong : ' + result.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            let response = xhr.responseJSON;

                            if(response && response.errors)  {
                                let message = Object.values(response.errors).flat().join('\n');
                                alert("Validation Error:\n" + message);
                            } else{
                                alert("Validation error: " + xhr.status + " " + error);
                            }
                        }
                    })
                })
            })
    </script>
</body>
</html>