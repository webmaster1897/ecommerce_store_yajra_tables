<meta name="csrf-token" content="{{ csrf_token() }}" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>



<div class="container mt-5">
    <h2 class="mb-4" id="form-title">User Registration</h2>
    @can('create users')
        <form id="userform" enctype="multipart/form-data">
            <input type="hidden" name="id" id="user_id" value="">
            <div class="row">
                <div class="col-md-8">
                    <div class="card p-4">
                        <h5 class="mb-3">User Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" id="first_name" class="form-control">
                                <span class="text-danger" id="first_name_error"></span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" id="last_name" class="form-control">
                                <span class="text-danger" id="last_name_error"></span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" id="email" class="form-control">
                                <span class="text-danger" id="email_error"></span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" id="password" class="form-control" placeholder="Enter Password">
                                <span class="text-danger" id="password_error"></span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    placeholder="03XXXXXXXXX">
                                <span class="text-danger" id="phone_error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 text-center">
                        <h5 class="mb-3">Profile Image</h5>
                        <img id="preview_image" src="{{ asset('images/default.png') }}" width="150" height="150"
                            class="mx-auto mb-3" style="object-fit:cover;border-radius:10px;border:1px solid">
                        <span class="text-danger" id="image_error"></span>
                        <input type="file" id="image-upload" class="form-control">
                        <button type="button" id="uploadBtn" class="btn btn-primary mt-2">
                            Upload Image
                        </button>
                    </div>
                </div>
            </div>
            <label class="form-label">Hobbies</label>
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Programming">
                        <label class="form-check-label">Programming</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Design">
                        <label class="form-check-label">Design</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Reading">
                        <label class="form-check-label">Reading</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input hobby" type="checkbox" name="hobbies[]" value="Gaming">
                        <label class="form-check-label">Gaming</label>
                    </div>
                </div>
            </div>
            <span class="text-danger" id="hobbies_error"></span>
            <button id="submitBtn" type="submit" class="btn btn-primary">Save User</button>
            <button id="cancelBtn" type="button" class="btn btn-secondary" style="display:none;">Cancel
                Edit</button>
        </form>
    @endcan
    <hr class="my-5">
    @can('view users')
        <h3 class="mb-3">All Users</h3>
       <table id="usersTable" class="table table-bordered" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Hobbies</th>
                    <th>Image</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    @endcan
</div>
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>


<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    const canEditUsers = @json(auth()->user()->can('edit users'));
    const canDeleteUsers = @json(auth()->user()->can('delete users'));
    let currentImage = null;
    //$('#image-upload').change(function(){
    //   let file=this.files[0];
    //  if(file){
    //      let reader=new FileReader();
    //      reader.onload=function(e){
    //$('#preview_image')
    //   .attr('src','/storage/'+user.image);

    //$('#preview_link')
    //    .attr('href','/storage/'+user.image);
    //      };
    //      reader.readAsDataURL(file);
    //  }
    //});

    //above workds
    $('#image-upload').change(function() {

        let file = this.files[0];

        if (file) {

            let reader = new FileReader();

            reader.onload = function(e) {

                $('#preview_image').attr(
                    'src',
                    e.target.result
                );

            };

            reader.readAsDataURL(file);
        }

    });
    //$('#uploadBtn').click(async function(){
    //    let path = await uploadImage();
    //    console.log("Uploaded path:", path);
    //    alert("Image uploaded");
    // });
    function uploadImage(userId = null, oldImage = null) {
        return new Promise(function(resolve, reject) {
            let file = $('#image-upload')[0].files[0];
            console.log("Selected File:", file);
            if (!file) {
                resolve(oldImage);
                return;
            }
            let formData = new FormData();
            formData.append('image', file);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
            formData.append(
                'first_name',
                $('#first_name').val()
            );
            formData.append(
                'last_name',
                $('#last_name').val()
            );
            formData.append(
                'email',
                $('#email').val()
            );
            if (userId) {
                formData.append('id', userId);
            }
            $.ajax({
                url: '/upload-image',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function(response) {
                    console.log("Server Response:", response);
                    $('#preview_image').attr(
                        'src',
                        '/storage/' + response.path
                    );

                    $('#preview_link').attr(
                        'href',
                        '/storage/' + response.path
                    );
                    console.log("Saved Path:", response.path);
                    resolve(response.path);
                },
                error: function(xhr) {
                    console.log('UPLOAD FAILED');
                    console.log('Status:', xhr.status);
                    console.log('Response:', xhr.responseText);

                    if (xhr.status === 422) {
                        alert(xhr.responseJSON.message);
                    }
                    if (xhr.status === 419) {
                        alert('Session expired. Please refresh the page.');
                    }
                    reject(xhr);
                }
            });
        });
    }




      let usersTable;
if ($('#usersTable').length) {
    usersTable = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("users.datatable") }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'first_name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'hobbies_list', name: 'hobbies', orderable: false },
            { data: 'image_html', name: 'image', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100]
    });
}



    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).ready(function() {
        loadUsers();
    });

    function loadUsers() {
        $.ajax({
            url: '/users',
            method: 'GET',
            success: function(response) {
                var users = response.data;
                var html = '';
                for (var i = 0; i < users.length; i++) {
                    var user = users[i];
                    //iterate every user to find firstname lastname email phone hobbies
                    html += '<tr>';
                    html += '<td>' + user.id + '</td>';
                    html += '<td>' + user.first_name + ' ' + user.last_name + '</td>';
                    html += '<td>' + user.email + '</td>';
                    html += '<td>' + user.phone + '</td>';
                    html += '<td>' + user.hobbies + '</td>';
                    if (user.image) {
                        html += '<td><a href="/storage/' + user.image + '" target="_blank">';
                        html += '<img src="/storage/' + user.image + '" width="50"></a></td>';
                    } else {
                        html += '<td><a href="/storage/images/default.png" target="_blank">';
                        html += '<img src="/images/default.png" width="50"></a></td>';
                    }
                    html += '<td>';
                    if (canEditUsers) {
                        html += '<button class="btn btn-sm btn-warning edit_btn" data-id="' + user.id +
                            '">Edit</button> ';
                    }
                    if (canDeleteUsers) {
                        html += '<button class="btn btn-sm btn-danger delete_btn" data-id="' + user.id +
                            '">Delete</button>';
                    }
                    html += '</td>';
                    html += '</tr>';
                }
                $('#table_body').html(html);
            }
        });
    }
    $('#userform').submit(async function(e) {
        e.preventDefault();
        $('.text-danger').html('');
        var hobbies = [];
        $('.hobby:checked').each(function() {
            hobbies.push($(this).val());
        });
        var id = $('#user_id').val();
        let imagePath = await uploadImage(id, currentImage);

        var formData = {
            _token: $('meta[name="csrf-token"]').attr('content'),
            first_name: $('#first_name').val(),
            last_name: $('#last_name').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            password: $('#password').val(),
            hobbies: hobbies,
            image: imagePath
        };
        var url = '/users';
        var method = 'POST';
        if (id) {
            url = '/users/' + id;
            method = 'PUT';
        }
        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {

                alert(response.message);

                // reload only profile image
                if (response.data.image) {

                    $('#preview_image').attr(
                        'src',
                        "{{ asset('storage') }}/" + response.data.image + "?t=" + new Date()
                        .getTime()
                    );

                } else {

                    $('#preview_image').attr(
                        'src',
                        "{{ asset('images/default.png') }}"
                    );

                }

                resetForm();
                usersTable.ajax.reload(null, false);
       //         loadUsers();
            },
            error: function(xhr) {
                //validation rule eroros
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    console.log(xhr.responseJSON);
                    if (errors.first_name) $('#first_name_error').html(errors.first_name[0]);
                    if (errors.last_name) $('#last_name_error').html(errors.last_name[0]);
                    if (errors.email) $('#email_error').html(errors.email[0]);
                    if (errors.phone) $('#phone_error').html(errors.phone[0]);
                    if (errors.password) $('#password_error').html(errors.password[0]);
                    if (errors.hobbies) $('#hobbies_error').html(errors.hobbies[0]);
                } else {
                    alert('Something went wrong.');
                }
            }
        });
    });
    $(document).on('click', '.edit_btn', function() {
        var id = $(this).data('id');

        $.ajax({
            url: '/users/' + id,
            method: 'GET',
            success: function(response) {
                var user = response.data;
                currentImage = user.image;
                $('#user_id').val(user.id);
                $('#first_name').val(user.first_name);
                $('#last_name').val(user.last_name);
                $('#email').val(user.email).prop('readonly', true);
                $('#phone').val(user.phone);
                if (user.image) {
                    $('#preview_image')
                        .attr('src', '/storage/' + user.image);
                }
                $('#password').val('');
                $('.hobby').prop('checked', false);
                var hobbies = user.hobbies ? user.hobbies.split(',') : [];
                for (var i = 0; i < hobbies.length; i++) {
                    $('.hobby[value="' + hobbies[i] + '"]').prop('checked', true);
                }

                    $('#form-title').text('Update User');
                $('#submitBtn').text('Update User');   // fixed: was #save_btn
                $('#cancelBtn').show();                // fixed: was #cancel_btn
                $('html, body').animate({ scrollTop: $('#userform').offset().top }, 500);
            }
        });
    });

    $('#cancelBtn').click(function() {
        resetForm();
    });
    $(document).on('click', '.delete_btn', function() {
        var id = $(this).data('id');

        if (confirm('Delete this user?')) {
            $.ajax({
                url: '/users/' + id,
                method: 'DELETE',
                success: function(response) {
                    alert(response.message);
                 //   loadUsers();
                 usersTable.ajax.reload(null, false);
                   // usersTable.ajax.reload(null, false);
                }
            });
        }
    });

    function resetForm() {
        $('#userform')[0].reset();
        $('#user_id').val('');
        $('.text-danger').html('');
        $('#form-title').text('Add User');
          $('#submitBtn').text('Save User');   // fixed: was #save_btn
        $('#cancelBtn').hide(); 
        currentImage = null;
        $('#preview_image').attr('src', '/images/default.png');
        $('#email').prop('readonly', false);
    }
</script>
