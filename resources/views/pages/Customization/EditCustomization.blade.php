@extends('layouts.dashboard')
@section('content')

<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: white;
        padding: 20px;
        margin: 15px 0;
    }

    .table-container {
        max-height: 500px;
        overflow-y: auto;
    }

    .btn-custom {
        background-color: #007bff;
        color: white;
        font-weight: 600;
    }

    .btn-custom:hover {
        background-color: #0056b3;
    }

    .form-label {
        font-weight: bold;
    }

    .form-section {
        display: none;
    }
</style>

    <div class="container">
        <h2 class="text-center mb-4">Customization Category</h2>
        <div style="text-align: right">
            <button class="btn btn-custom" onclick="showAddForm()"> <span class="glyphicon glyphicon-plus"></span> Add</button>
        </div>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Category ID</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Photo</th>
                        <th scope="col" style="text-align: center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($customization_Category->isEmpty())
                        <tr>
                            <td colspan="5">No Customization Category found.</td>
                        </tr>
                    @else
                        @foreach($customization_Category as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->Category_Name}}</td>
                                <td>
                                    @if($item->photo)
                                        <img src="{{ asset($item->photo) }}" alt="{{ $item->Item_Name }}" width="40" height="40">
                                    @else
                                        No photo
                                    @endif
                                </td>

                                <td style="text-align: center">
                                    <form action="{{ route('DELETE_Category', $item->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Customization Category?');">
                                            <span class="glyphicon glyphicon-trash"></span> Delete
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div id="addCategorySection" class="form-section">
            <h4>Add New customization_Category</h4>
            <div class="card">
                <form method="POST" id="addUserForm" action="{{ route('customization_Category.store', $ID) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="Category_Name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="Category_Name" name="Category_Name" placeholder="Enter Category Name" required>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-custom"><span class="glyphicon glyphicon-plus"></span> Add</button>
                    <button type="button" class="btn btn-secondary" onclick="hideForms()"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
                </form>
            </div>
        </div>

        <h2 class="text-center mb-4">Customization Part</h2>
        <div style="text-align: right">
            <button class="btn btn-custom" onclick="showAddPartForm()"> <span class="glyphicon glyphicon-plus"></span> Add</button>
        </div>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Part ID</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Part Name</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Preview Photo</th>
                        <th scope="col" style="text-align: center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($customization_Part->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center">No Customization Part found.</td>
                        </tr>
                    @else
                        @foreach($customization_Part as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->category->Category_Name ?? 'Unknown' }}</td>
                                <td>{{ $item->parts_Name }}</td>
                                <td>
                                    @if($item->photo)
                                        <img src="{{ asset($item->photo) }}" alt="Photo" width="40" height="40">
                                    @else
                                        No photo
                                    @endif
                                </td>
                                <td>
                                    @if($item->Preview_photo)
                                        <img src="{{ asset($item->Preview_photo) }}" alt="Preview Photo" width="40" height="40">
                                    @else
                                        No photo
                                    @endif
                                </td>
                                <td style="text-align: center">
                                    <form action="{{ route('DELETE_item', $item->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Customization item?');">
                                            <span class="glyphicon glyphicon-trash"></span> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>

        </div>

        <div id="addPartSection" class="form-section">
            <h4>Add New Part</h4>
            <div class="card">
                <form method="POST" id="addUserForm" action="{{ route('Add_customization_Part.store', $ID) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="Category_Name" class="form-label">Category Name</label>
                        <select class="form-control" id="Category_Name" name="Category_Name" required>
                            <option value="" disabled selected>Select a category</option>
                            @foreach($customization_Category as $category)
                                <option value="{{ $category->id }}">{{ $category->Category_Name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="parts_Name" class="form-label">Part Name</label>
                        <input type="text" class="form-control" id="parts_Name" name="parts_Name" placeholder="Enter Part Name" required>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="Preview_photo" class="form-label">Preview Photo</label>
                        <input type="file" class="form-control" id="Preview_photo" name="Preview_photo" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-custom"><span class="glyphicon glyphicon-plus"></span> Add</button>
                    <button type="button" class="btn btn-secondary" onclick="hidePartForms()"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
                </form>

            </div>
        </div>


            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

    </div>


    <script>
        function showAddForm() {
            document.getElementById('addCategorySection').style.display = 'block';
        }

        function hideForms() {
            document.getElementById('addCategorySection').style.display = 'none';
        }
        function showAddPartForm() {
            document.getElementById('addPartSection').style.display = 'block';
        }

        function hidePartForms() {
            document.getElementById('addPartSection').style.display = 'none';
        }
    </script>
@endsection
