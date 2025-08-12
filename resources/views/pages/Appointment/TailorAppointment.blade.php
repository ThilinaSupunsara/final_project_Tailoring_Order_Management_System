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
        <h2 class="text-center mb-4">Appointment</h2>

        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer ID</th>
                        <th scope="col">subject</th>
                        <th scope="col">Design Preference</th>
                        <th scope="col">Fabric Type</th>
                        <th scope="col">Age</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">status</th>
                        <th scope="col" style="text-align: right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($appointment->isEmpty())
                        <tr>
                            <td colspan="6">No appointment yet.</td>
                        </tr>
                    @else
                        @foreach($appointment as $request)
                            <tr>
                                <td>{{ $request->id }}</td>
                                <td>{{ $request->customer_id }}</td>
                                <td>{{ $request->subject }}</td>
                                <td>{{ $request->DesignPreference }}z</td>
                                <td>{{ $request->FabriTtype }}</td>
                                <td>{{ $request->Age }}</td>
                                <td>{{ $request->Quantity }}</td>

                                <td>
                                    <span class="badge
                                    @if($request->status === 'in_progress')  text-bg-primary
                                    @elseif($request->status === 'Reject') text-bg-warning
                                    @elseif($request->status === 'Accept') text-bg-success
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                    </span>
                                </td>

                                <td style="text-align: right">
                                    @php
                                        $relatedMeasurement = $MeasurementProfile->firstWhere('appointment_id', $request->id);
                                    @endphp

                                    @if($relatedMeasurement && $relatedMeasurement->created_at != $relatedMeasurement->updated_at)

                                        <button style="width: 11rem" class="btn btn-info btn-sm" onclick="window.location.href='{{ route('invoices.Index', $request->id) }}'">
                                            <span class="glyphicon glyphicon-file"></span> Invoice
                                        </button>
                                    @elseif($request->status === 'Accept')

                                        <button class="btn btn-success btn-sm" onclick="show({{ json_encode($request) }})">
                                            <span class="glyphicon glyphicon-list-alt"></span> Measurement
                                        </button>
                                    @else
                                        
                                        <button style="width: 11rem" class="btn btn-primary btn-sm" onclick="showEditForm({{ json_encode($request) }})">
                                            <span class="glyphicon glyphicon-search"></span> Check
                                        </button>
                                    @endif
                                    <button class="btn btn-secondary btn-sm" style="border-radius: 50%;" onclick="window.location.href='{{ route('chat.index', $request->customer_id) }}'">
                                        <span class="glyphicon glyphicon-envelope"></span>
                                    </button>
                                    <button class="btn btn-secondary btn-sm" style="border-radius: 50%;" onclick="window.location.href='{{ route('users.ShowProfile',$request->customer_id) }}'">
                                        <span class="glyphicon glyphicon-eye-open"></span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>



        <div id="editUserSection" class="form-section">
            <h4>Update Appointment</h4>
            <div class="card">
                <form method="POST" id="updateUserForm" action="{{ route('TailorAppointment.update', '') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Subject:</label>
                        <p id="subject"></p>
                    </div>
                    <div class="mb-3">
                        <label>Design Preference:</label>
                        <p id="DesignPreference"></p>
                    </div>
                    <div class="mb-3">
                        <label>Customized Item :</label>
                        <a id="CustomizedItem" href="" target="_blank">View</a></p>
                    </div>
                    <div class="mb-3">
                        <label>Fabri Ttype:</label>
                        <p id="FabriTtype"></p>
                    </div>
                    <div class="mb-3">
                        <label>Age:</label>
                        <p id="Age"></p>
                    </div>
                    <div class="mb-3">
                        <label>Quantity:</label>
                        <p id="Quantity"></p>
                    </div>
                    <div class="mb-3">
                        <label>feedback:</label>
                        <p id="feedback"></p>
                        <p id="nosolutionMessage" style="display: none;">No feedback yet</p>
                    </div>
                    <div class="mb-3">
                        <label>Uploaded file:</label><br>
                        <img id="file" src="" alt="Uploaded file" style="width: 300px; height: auto; display: none;" />
                        <p id="nofileMessage" style="display: none;">No file uploaded.</p>
                    </div>

                    <div class="mb-3">
                        <label for="feedback">feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="3" placeholder="Enter feedback"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status">Update Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="in_progress">in_progress</option>
                            <option value="Accept">Accept</option>
                            <option value="Reject">Reject</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-custom"><span class="glyphicon glyphicon-share"></span> Save Changes</button>
                    <button type="button" class="btn btn-secondary" onclick="hideForm()"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
                </form>
            </div>
        </div>


        <div id="editMeasurementSection" class="form-section">
            <h4>Add Measurement </h4>
            <div class="card">

                    <div class="mb-3">
                        <label>Subject:</label>
                        <p id="subjec"></p>
                    </div>
                    <div class="mb-3">
                        <label>Design Preference:</label>
                        <p id="DesignPreferenc"></p>
                    </div>
                    <div class="mb-3">
                        <label>Customized Item :</label>
                        <a id="CustomizedIte" href="" target="_blank">View</a></p>
                    </div>
                    <div class="mb-3">
                        <label>Fabri Ttype:</label>
                        <p id="FabriTtyp"></p>
                    </div>
                    <div class="mb-3">
                        <label>Age:</label>
                        <p id="Ag"></p>
                    </div>
                    <div class="mb-3">
                        <label>Quantity:</label>
                        <p id="Quantit"></p>
                    </div>
                    <div class="mb-3">
                        <label>feedback:</label>
                        <p id="feedbac"></p>
                        <p id="nosolutionMessage" style="display: none;">No feedback yet</p>
                    </div>
                    <div class="mb-3">
                        <label>Uploaded file:</label><br>
                        <img id="fil" src="" alt="Uploaded file" style="width: 300px; height: auto; display: none;" />
                        <p id="nofileMessage" style="display: none;">No file uploaded.</p>
                    </div>


                    <h2 class="text-center mb-4">Add Measurement Details</h2>

                    <form method="POST" id="updateMeasurementForm" action="" enctype="multipart/form-data">
                        @csrf

                        <div id="measurementRows">
                            <div class="row mb-3 measurement-row">
                                <div class="col-sm-5 mb-2">
                                    <label for="measurementName1" class="form-label">Measurement Name</label>
                                    <input type="text" class="form-control" name="measurement_names[]" placeholder="e.g., Chest, Waist, Sleeve Length" required>
                                </div>
                                <div class="col-sm-4 mb-2">
                                    <label for="measurementNote1" class="form-label">Notes</label>
                                    <input type="text" class="form-control" name="measurement_notes[]">
                                </div>
                                <div class="col-sm-3 mb-2">
                                    <label for="measurementfile1" class="form-label">Example Photo</label>
                                    <input type="file" class="form-control" name="measurement_files[]" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <button type="button" id="addMeasurement" class="btn btn-secondary btn-sm">+ Add more measurements</button>
                        </div>

                        <button type="submit" class="btn btn-custom"><span class="glyphicon glyphicon-share"></span> Add Measurement</button>
                        <button type="button" class="btn btn-secondary" onclick="hideForms()"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
                    </form>
            </div>
        </div>

    </div>


    <script>
        function hideForm() {
            document.getElementById('editUserSection').style.display = 'none';
        }

        function showEditForm(request) {
            document.getElementById('editUserSection').style.display = 'block';

            document.getElementById('subject').innerText = request.subject;
            document.getElementById('DesignPreference').innerText = request.DesignPreference;
            document.getElementById('FabriTtype').innerText = request.FabriTtype;
            document.getElementById('Age').innerText = request.Age;
            document.getElementById('Quantity').innerText = request.Quantity;
            document.getElementById('feedback').innerText = request.feedback;
            document.getElementById('updateUserForm').action = "{{ route('TailorAppointment.update', '') }}/" + request.id;
            document.getElementById('CustomizedItem').href = "{{ route('Customized.View', '') }}/"+request.Customization_Item_Id;

            if (request.file) {
                document.getElementById('file').src = "{{ asset('') }}" + request.file;
                document.getElementById('file').style.display = 'block';
                document.getElementById('nofileMessage').style.display = 'none';
            } else {
                document.getElementById('file').style.display = 'none';
                document.getElementById('nofileMessage').style.display = 'block';
            }
            if (request.feedback) {
                document.getElementById('nosolutionMessage').style.display = 'none';
            } else {
                document.getElementById('nosolutionMessage').style.display = 'block';
            }
          }
    </script>

<script>
    function hideForms() {
        document.getElementById('editMeasurementSection').style.display = 'none';
    }

    function show(request) {
        document.getElementById('editMeasurementSection').style.display = 'block';

        document.getElementById('subjec').innerText = request.subject;
        document.getElementById('DesignPreferenc').innerText = request.DesignPreference;
        document.getElementById('FabriTtyp').innerText = request.FabriTtype;
        document.getElementById('Ag').innerText = request.Age;
        document.getElementById('Quantit').innerText = request.Quantity;
        document.getElementById('feedbac').innerText = request.feedback;
        document.getElementById('updateMeasurementForm').action = "{{ route('measurements.store', '') }}/" + request.id;
        document.getElementById('CustomizedIte').href = `{{ route('Customized.View', '') }}/${request.Customization_Item_Id}`;

        if (request.file) {
            document.getElementById('fil').src = "{{ asset('') }}" + request.file;
            document.getElementById('fil').style.display = 'block';
            document.getElementById('nofileMessage').style.display = 'none';
        } else {
            document.getElementById('fil').style.display = 'none';
            document.getElementById('nofileMessage').style.display = 'block';
        }
        if (request.feedback) {
            document.getElementById('nosolutionMessage').style.display = 'none';
        } else {
            document.getElementById('nosolutionMessage').style.display = 'block';
        }
      }
</script>

<script>
    document.getElementById('addMeasurement').addEventListener('click', function () {
        const measurementRows = document.getElementById('measurementRows');
        const newRow = `
            <div class="row mb-3 measurement-row">
                <div class="col-sm-5 mb-2">
                    <label class="form-label">Measurement Name</label>
                    <input type="text" class="form-control" name="measurement_names[]" placeholder="e.g., Chest, Waist, Sleeve Length" required>
                </div>
                <div class="col-sm-4 mb-2">
                    <label class="form-label">Notes</label>
                    <input type="text" class="form-control" name="measurement_notes[]">
                </div>
                <div class="col-sm-3 mb-2">
                    <label class="form-label">Example Photo</label>
                    <input type="file" class="form-control" name="measurement_files[]" required>
                </div>
            </div>
        `;
        measurementRows.insertAdjacentHTML('beforeend', newRow);
    });
</script>

@endsection
