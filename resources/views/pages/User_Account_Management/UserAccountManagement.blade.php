@extends('layouts.dashboard')
@section('content')



<div  style="margin-left: 10px" style="margin-right: 10px">
    <h2 class="text-center mb-4">User Account Management</h2>


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Manage Users (Tailors & Customers)</h4>
        <button class="btn btn-custom" onclick="showAddForm()"><span class="glyphicon glyphicon-plus"></span> Add New User</button>
    </div>


<div class="table-container">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>First_Name</th>
                <th>Last_Name</th>
                <th>Phone_number</th>
                <th>Street</th>
                <th>City</th>
                <th>State</th>
                <th>Postal_Code</th>
                <th>Type</th>
                <th>Email</th>
                <th>Verified_At</th>
                <th>Created_At</th>
                <th>Updated_At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="userTableBody">
            @foreach ($users as $user)
                <tr>
                    <td><a href="{{ route('users.ShowProfile', $user->id) }}" class="btn">{{ $user->id }}</a></td>
                    <td>{{ $user->FirstName }}</td>
                    <td>{{ $user->LastName }}</td>
                    <td>{{ $user->Phone_number }}</td>
                    <td>{{ $user->Street }}</td>
                    <td>{{ $user->City }}</td>
                    <td>{{ $user->State }}</td>
                    <td>{{ $user->Postal_Code }}</td>
                    <td>{{ $user->ProfileType }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i') : 'Not Verified' }}</td>
                    <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $user->updated_at->format('Y-m-d H:i') }}</td>

                    <td>

                        <button class="btn btn-success btn-sm mb-2" onclick="showEditForm('{{ $user->FirstName }}', '{{ $user->LastName }}', '{{ $user->Phone_number }}', '{{ $user->Street }}', '{{ $user->City }}', '{{ $user->State }}', '{{ $user->Postal_Code }}', '{{ $user->ProfileType }}',{{ $user->id }})"><span class="glyphicon glyphicon-cog"></span></button>
                        <a href="{{ route('users.destroy',$user->id) }}" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this user?');">
                            <span class="glyphicon glyphicon-trash"></span>
                         </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


    <div id="addUserSection" class="form-section">
        <h4>Add New User</h4>
        <div class="card">
                <form method="POST" id="addUserForm" action="{{ route('users.store') }}">
                    @csrf
                    <div class="mb-3">
                        <div class="row">
                            <div class="col">
                                <label for="FirstName" class="form-label">First Name</label>
                                <x-text-input type="text" class="form-control" name="FirstName" id="FirstName" placeholder="Type your First Name" :value="old('FirstName')" required autofocus autocomplete="FirstName"/>
                                <x-input-error :messages="$errors->get('FirstName')" class="mt-2" />
                            </div>
                            <div class="col">
                                <label for="LastName" class="form-label">Last Name</label>
                                <x-text-input type="text" class="form-control" name="LastName" id="LastName" placeholder="Type your Last Name" :value="old('LastName')" required autofocus autocomplete="LastName"/>
                            </div>
                        </div>
                      </div>

                  <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <x-text-input id="email" class="form-control" type="email" name="email" placeholder="Type your Email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                  </div>

                  <div class="mb-3">
                    <label for="Phone_number" class="form-label">Phone_number</label>
                    <x-text-input type="number" class="form-control" name="Phone_number" id="Phone_number" placeholder="Type your Phone_number" :value="old('Phone_number')" required autofocus autocomplete="Phone_number" required/>
                    <x-input-error :messages="$errors->get('Phone_number')" class="mt-2" />
                  </div>

                  <div class="mb-3">
                    <label for="Address" class="form-label">Address</label>
                    <div class="row">
                        <div class="col">
                            <label for="Street" class="form-label">Street</label>
                            <x-text-input type="text" class="form-control" name="Street" id="Street" placeholder="Type your Street" :value="old('Street')" required autofocus autocomplete="Street"/>
                        </div>
                        <div class="col">
                            <label for="City" class="form-label">City</label>
                            <x-text-input type="text" class="form-control" name="City" id="City" placeholder="Type your City" :value="old('City')" required autofocus autocomplete="City"/>
                        </div>
                        <div class="col">
                            <label for="State" class="form-label">State</label>
                            <x-text-input type="text" class="form-control" name="State" id="State" placeholder="Type your State" :value="old('State')" required autofocus autocomplete="State"/>
                        </div>
                        <div class="col">
                            <label for=" Postal_Code" class="form-label"> Postal_Code</label>
                            <x-text-input type="text" class="form-control" name="Postal_Code" id="Postal_Code" placeholder="Type your Postal_Code" :value="old('Postal_Code')" required autofocus autocomplete="Postal_Code"/>
                        </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <label for="password" class="form-label">password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Type your password" required>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                  </div>
                  <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Type your Confirm Password" required>
                  </div>

                  <div class="mb-3">
                    <label>Select your profile type:</label>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="ProfileType" id="Admin" value="Admin" checked>
                      <label class="form-check-label" for="Admin">
                        Admin
                      </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="ProfileType" id="Customer" value="Customer" checked>
                        <label class="form-check-label" for="Customer">
                          Customer
                        </label>
                      </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="ProfileType" id="Tailor" value="Tailor">
                      <label class="form-check-label" for="Tailor">
                        Tailor
                      </label>
                    </div>
                  </div>

                <button type="submit" class="btn btn-custom">Add User</button>
                <button type="button" class="btn btn-secondary" onclick="hideForms()">Cancel</button>
            </form>
        </div>
    </div>


    <div id="editUserSection" class="form-section">
        <h4>Edit User</h4>
        <div class="card">

            <form method="POST" id="updateUserForm" action="{{ route('users.update', '') }}">
                @csrf
                @method('PUT')
                    <div class="mb-3">
                        <div class="row">
                            <div class="col">
                                <label for="FirstName" class="form-label">First Name</label>
                                <x-text-input type="text" class="form-control" name="FirstName" id="editFirstName" placeholder="Type your First Name" :value="old('FirstName')" required autofocus autocomplete="FirstName"/>
                                <x-input-error :messages="$errors->get('FirstName')" class="mt-2" />
                            </div>
                            <div class="col">
                                <label for="LastName" class="form-label">Last Name</label>
                                <x-text-input type="text" class="form-control" name="LastName" id="editLastName" placeholder="Type your Last Name" :value="old('LastName')" required autofocus autocomplete="LastName"/>
                            </div>
                        </div>
                      </div>



                  <div class="mb-3">
                    <label for="Phone_number" class="form-label">Phone_number</label>
                    <x-text-input type="number" class="form-control" name="Phone_number" id="editPhone_number" placeholder="Type your Phone_number" :value="old('Phone_number')" required autofocus autocomplete="Phone_number" required/>
                    <x-input-error :messages="$errors->get('Phone_number')" class="mt-2" />
                  </div>

                  <div class="mb-3">
                    <label for="Address" class="form-label">Address</label>
                    <div class="row">
                        <div class="col">
                            <label for="Street" class="form-label">Street</label>
                            <x-text-input type="text" class="form-control" name="Street" id="editStreet" placeholder="Type your Street" :value="old('Street')" required autofocus autocomplete="Street"/>
                        </div>
                        <div class="col">
                            <label for="City" class="form-label">City</label>
                            <x-text-input type="text" class="form-control" name="City" id="editCity" placeholder="Type your City" :value="old('City')" required autofocus autocomplete="City"/>
                        </div>
                        <div class="col">
                            <label for="State" class="form-label">State</label>
                            <x-text-input type="text" class="form-control" name="State" id="editState" placeholder="Type your State" :value="old('State')" required autofocus autocomplete="State"/>
                        </div>
                        <div class="col">
                            <label for=" Postal_Code" class="form-label"> Postal_Code</label>
                            <x-text-input type="text" class="form-control" name="Postal_Code" id="editPostal_Code" placeholder="Type your Postal_Code" :value="old('Postal_Code')" required autofocus autocomplete="Postal_Code"/>
                        </div>
                    </div>
                  </div>



                  <div class="mb-3">
                    <label>Select your profile type:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="editProfileType" id="ProfileTypeAdmin" value="Admin" >
                        <label class="form-check-label" for="ProfileTypeAdmin">Admin</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="editProfileType" id="ProfileTypeCustomer" value="Customer" checked>
                        <label class="form-check-label" for="ProfileTypeCustomer">Customer</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="editProfileType" id="ProfileTypeTailor" value="Tailor">
                        <label class="form-check-label" for="ProfileTypeTailor">Tailor</label>
                    </div>
                </div>


                <button type="submit" class="btn btn-custom">Save Changes</button>
                <button type="button" class="btn btn-secondary" onclick="hideForms()">Cancel</button>
            </form>
        </div>
    </div>

</div>


<style>
    body {
        background-color: white;
    }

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
        document.getElementById('editUserSection').style.display = 'none';
    }

    function showEditForm(FirstName, LastName, Phone_number, Street, City, State, Postal_Code, ProfileType,id) {
        document.getElementById('editUserSection').style.display = 'block';
        document.getElementById('addUserSection').style.display = 'none';

        document.getElementById('editFirstName').value = FirstName;
        document.getElementById('editLastName').value = LastName;
        document.getElementById('editPhone_number').value = Phone_number;
        document.getElementById('editStreet').value = Street;
        document.getElementById('editCity').value = City;
        document.getElementById('editState').value = State;
        document.getElementById('editPostal_Code').value = Postal_Code;
        document.getElementById('updateUserForm').action = "{{ route('users.update', '') }}/" + id;

        const profileTypeInput = document.querySelector(`input[name="editProfileType"][value="${ProfileType}"]`);
        if (profileTypeInput) {
            profileTypeInput.checked = true;
        } else {
            console.error(`ProfileType "${ProfileType}" not found.`);
        }
    }

    function hideForms() {
        document.getElementById('addUserSection').style.display = 'none';
        document.getElementById('editUserSection').style.display = 'none';
    }


</script>


@endsection
