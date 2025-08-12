@extends('layouts.dashboard')
@section('content')

    <div class="container">
        <h2 class="text-center mb-4">Customization Items</h2>
        <div style="text-align: right">
            <button class="btn btn-custom" onclick="showAddForm()"> <span class="glyphicon glyphicon-plus"></span> Add</button>
        </div>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Customization ID</th>
                        <th scope="col">Item Name</th>
                        <th scope="col">Photo</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="text-align: center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($customization_Item->isEmpty())
                        <tr>
                            <td colspan="5">No customization items found.</td>
                        </tr>
                    @else
                        @foreach($customization_Item as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->Item_Name }}</td>
                                <td>
                                    @if($item->photo)
                                        <img src="{{ asset($item->photo) }}" alt="{{ $item->Item_Name }}" width="50" height="50">
                                    @else
                                        No photo
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('toggleStatus', $item->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('PUT')
                                        @if($item->status === 'Unpublish')
                                            <button type="submit " style="width: 11rem" class="btn btn-primary btn-sm">
                                                Set to Publish
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                Set to Unpublish
                                            </button>
                                        @endif
                                    </form>
                                </td>

                                <td style="text-align: center">
                                    <button  class="btn btn-success btn-sm " onclick="window.location.href='{{ route('EditCustomization',$item->id) }}'">
                                        <span class="glyphicon glyphicon-cog"></span>
                                    </button>
                                    <form action="{{ route('Delete_Admin-Customization_Items',$item->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Customization Items?');">
                                            <span class="glyphicon glyphicon-trash"></span>
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div id="addUserSection" class="form-section">
            <h4>Add New Customization Item</h4>
            <div class="card">
                <form method="POST" id="addUserForm" action="{{ route('Add_Customization_Item.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="item_name" class="form-label">Item Name</label>
                        <input type="text" class="form-control" id="item_name" name="Item_Name" placeholder="Enter item name" required>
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

    </div>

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

    <script>
        function showAddForm() {
            document.getElementById('addUserSection').style.display = 'block';
        }

        function hideForms() {
            document.getElementById('addUserSection').style.display = 'none';
        }
    </script>
@endsection
