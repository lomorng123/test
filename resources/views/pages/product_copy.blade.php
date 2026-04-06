@extends('master')
@section('title', 'Product')

@section('styles')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        #product-table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        #product-table thead {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            font-weight: 600;
        }

        #product-table tbody tr:hover {
            background-color: #f2f7ff;
            transition: 0.3s;
        }

        #product-table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
        }
    </style>
@endsection


@section('content')
    <div class="container-fluid py-3">
        <h1 class="mb-4">Product List</h1>

        <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#addProductModal">
            Add Product
        </button>

        <table id="product-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>


    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg rounded-4">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="addProductForm" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Product Name</label>
                            <input type="text" class="form-control rounded-3" name="name"
                                placeholder="Enter product name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Product Price</label>
                            <input type="number" class="form-control rounded-3" name="price"
                                placeholder="Enter product price">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select class="form-select rounded-3" id="productCategory" name="category">
                                <option disabled selected>Select category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->cat_id }}">{{ $category->cat_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image</label>
                            <input type="file" class="form-control rounded-3" name="image" accept="image/*">
                        </div>

                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="button" id="saveProduct" class="btn btn-primary">
                        Save Product
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {

            // Initialize DataTable
            // let table = $('#product-table').DataTable({
            //     processing: true,
            //     serverSide: true,
            //     ajax: "{{ url('/product') }}",
            //     columns: [{
            //             data: 'id'
            //         },
            //         {
            //             data: 'image',
            //             render: function(data) {
            //                 return '<img src="' + data + '" width="50">';
            //             },
            //             orderable: false,
            //             searchable: false
            //         },
            //         {
            //             data: 'name'
            //         },
            //         {
            //             data: 'price'
            //         },
            //         {
            //             data: 'action',
            //             orderable: false,
            //             searchable: false
            //         }
            //     ]
            // });


            let table = $('#product-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url('/product') }}",
                
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'image',
                        render: function(data) {
                            return '<img src="' + data + '" width="50">';
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'price'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Select2
            $('#productCategory').select2({
                dropdownParent: $('#addProductModal'),
                width: '100%'
            });

            // Save product via AJAX
            $('#saveProduct').click(function() {

                let formData = new FormData($('#addProductForm')[0]);

                $.ajax({
                    url: "{{ url('/product/store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#addProductModal').modal('hide');
                        $('#addProductForm')[0].reset();
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        alert("Something went wrong!");
                    }
                });

            });

        });
    </script>
@endsection
