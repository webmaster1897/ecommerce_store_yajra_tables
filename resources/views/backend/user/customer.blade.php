<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Registration</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body>

    <div class="container mt-5">
        <h2 class="mb-4">Admin Page</h2>
        <p>Only users with <code>role = admin</code> can reach this page. Anyone else gets a 403.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
    </div>


    @can('create products')
        <div class="container mt-5">
            <h2 class="mb-4" id="form-title">Product Registration</h2>
            <form id="productsform" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="product_id" value="">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-4">
                            <h5 class="mb-3">Product Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" id="product_name" class="form-control"
                                        placeholder="Enter product name">
                                    <span class="text-danger" id="product_name_error"></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">SKU</label>
                                    <input type="text" name="sku" id="sku" class="form-control"
                                        placeholder="Enter SKU" readonly>
                                    <span class="text-danger" id="sku_error"></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category</label>

                                    <select id="category_id" name="category_id" class="form-select form-control">

                                        <option value="">Select a category</option>

                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">
                                                {{ $category->name }}
                                            </option>
                                        @endforeach

                                    </select>

                                    <span class="text-danger" id="category_id_error"></span>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Cost Price</label>
                                    <input type="number" step="0.01" name="cost_price" id="cost_price"
                                        class="form-control" placeholder="0.00">
                                    <span class="text-danger" id="cost_price_error"></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Selling Price</label>
                                    <input type="number" step="0.01" name="selling_price" id="selling_price"
                                        class="form-control" placeholder="0.00">
                                    <span class="text-danger" id="selling_price_error"></span>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3"
                                        placeholder="Enter product description"></textarea>
                                    <span class="text-danger" id="description_error"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card p-4 text-center">
                            <h5 class="mb-3">Product Image</h5>
                            <img id="preview_image" src="{{ asset('images/defpro.png') }}" width="150" height="150"
                                class="mx-auto mb-3" style="object-fit:cover;border-radius:10px;border:1px solid #ccc;">
                            <span class="text-danger" id="image_error"></span>
                            <input type="file" name="image" id="image-upload" class="form-control">
                            <button type="button" id="uploadBtn" class="btn btn-primary mt-2">
                                Upload Image
                            </button>

                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button id="submitBtn" type="submit" class="btn btn-primary">Save Product</button>
                    <button id="cancelBtn" type="button" class="btn btn-secondary" style="display:none;">Cancel
                        Edit</button>
                </div>
            </form>
        </div>
    @endcan
    @can('view products')

        <div class="container mt-5">

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Product Catalog</h1>
                </div>
                <div class="card shadow mb-4">

                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Product List
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                    <table id="productsTable" class="table table-bordered" width="100%" cellspacing="0">
      
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>SKU</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        @can('view price')
                                            <th>Cost Price</th>
                                        @endcan
                                        <th>Selling Price</th>
                                        <th>Description</th>
                                          <th>Category</th>
        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcan

 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    let currentImage = null;
    const canViewPrice = @json(auth()->user()->can('view price'));

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $('#image-upload').change(function() {
        let file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = e => $('#preview_image').attr('src', e.target.result);
            reader.readAsDataURL(file);
        }
    });

    $('#category_id').change(function() {
        let categoryId = $(this).val();
        if (!categoryId) { $('#sku').val(''); return; }
        $('#sku').val('Generating...');
        $.ajax({
            url: '/products/next-sku/' + categoryId,
            type: 'GET',
            success: response => $('#sku').val(response.sku),
            error: function() {
                $('#sku').val('');
                alert('Unable to generate SKU.');
            }
        });
    });

    function uploadImage(productId = null, oldImage = null) {
        return new Promise(function(resolve, reject) {
            let file = $('#image-upload')[0].files[0];
            if (!file) {
                resolve(oldImage || 'images/defpro.png');
                return;
            }
            let formData = new FormData();
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
            formData.append('image', file);
            formData.append('name', $('#product_name').val());
            formData.append('sku', $('#sku').val());
            formData.append('category', $('#category_id').val());
            if (productId) formData.append('id', productId);

            $.ajax({
                url: '/upload-products',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#preview_image').attr('src', '/storage/' + response.path);
                    resolve(response.path);
                },
                error: function(xhr) {
                    if (xhr.status === 422) alert(xhr.responseJSON.message);
                    reject(xhr);
                }
            });
        });
    }

    // ---- DataTables init ----
    let columns = [
        { data: 'id', name: 'id' },
        { data: 'sku', name: 'sku' },
        {
            data: 'image', name: 'image', orderable: false, searchable: false,
            render: function(data) {
                let src = data ? '/storage/' + data : 'images/defpro.png';
                return '<a href="' + src + '" target="_blank"><img src="' + src + '" width="50"></a>';
            }
        },
        { data: 'name', name: 'name' },
    ];
    if (canViewPrice) {
        columns.push({
            data: 'costprice', name: 'costprice',
            render: data => data + ' $'
        });
    }
    columns.push(
        { data: 'sellingprice', name: 'sellingprice', render: data => data + ' $' },
        { data: 'description', name: 'description', orderable: false },
        { data: 'category_name', name: 'category_name' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
    );

    const productsTable = $('#productsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("products.datatable") }}',
        columns: columns,
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100]
    });

    $('#productsform').submit(async function(e) {
        e.preventDefault();
        $('.text-danger').html('');
        var id = $('#product_id').val();
        let imagePath = await uploadImage(id, currentImage);
        if (!imagePath) imagePath = 'images/defpro.png';

        var formData = {
            name: $('#product_name').val(),
            sku: $('#sku').val(),
            cost_price: $('#cost_price').val(),
            selling_price: $('#selling_price').val(),
            description: $('#description').val(),
            category_id: $('#category_id').val(),
           
            image: imagePath,
        };
        var url = '/products', method = 'POST';
        if (id) { url = '/products/' + id; method = 'PUT'; }

        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                alert(response.message);
                resetForm();
                productsTable.ajax.reload(null, false);
            },
            error: function(xhr) {
                if (xhr.status === 419) {
                    alert('Session expired. Reloading page.');
                    window.location.reload();
                    return;
                }
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    if (errors.name) $('#product_name_error').html(errors.name[0]);
                    if (errors.sku) $('#sku_error').html(errors.sku[0]);
                    if (errors.cost_price) $('#cost_price_error').html(errors.cost_price[0]);
                    if (errors.selling_price) $('#selling_price_error').html(errors.selling_price[0]);
                    if (errors.description) $('#description_error').html(errors.description[0]);
                    if (errors.category_id) $('#category_id_error').html(errors.category_id[0]);
                   
                } else {
                    alert('Something went wrong.');
                }
            }
        });
    });

    $(document).on('click', '.edit_btn', function() {
        let row = productsTable.row($(this).closest('tr')).data();
        if (!row) { alert('Product not found.'); return; }

        $('#product_id').val(row.id);
        $('#product_name').val(row.name);
        $('#sku').val(row.sku);
        $('#category_id').val(row.category_id);
        $('#cost_price').val(row.costprice);
        $('#selling_price').val(row.sellingprice);
        $('#description').val(row.description);
   

        if (row.image) {
            $('#preview_image').attr('src', '/storage/' + row.image);
            currentImage = row.image;
        } else {
            $('#preview_image').attr('src', "{{ asset('images/defpro.png') }}");
            currentImage = null;
        }

        $('#submitBtn').text('Update Product').removeClass('btn-primary').addClass('btn-success');
        $('#cancelBtn').show();
        $('html, body').animate({ scrollTop: $('#productsform').offset().top }, 500);
    });

    $(document).on('click', '.delete_btn', function() {
        let productId = $(this).data('id');
        if (!confirm('Are you sure you want to delete this product?')) return;

        $.ajax({
            url: '/products/' + productId,
            type: 'DELETE',
            success: function(response) {
                alert(response.message);
                productsTable.ajax.reload(null, false);
            },
            error: function(xhr) {
                if (xhr.status === 404) alert('Product not found.');
                else alert('Unable to delete product.');
            }
        });
    });

    $('#cancelBtn').on('click', resetForm);

    function resetForm() {
        $('#productsform')[0].reset();
        $('#product_id').val('');
        $('#sku').val('');
        $('#category_id').val('');
        $('.text-danger').html('');
        currentImage = null;
        $('#preview_image').attr('src', "{{ asset('images/defpro.png') }}");
        $('#image-upload').val('');
        $('#submitBtn').text('Save Product').removeClass('btn-success').addClass('btn-primary');
        $('#cancelBtn').hide();
    }
</script>
</body>

</html>
