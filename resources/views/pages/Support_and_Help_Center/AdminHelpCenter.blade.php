@extends('layouts.dashboard')
@section('content')

    <div class="container">
        <h2 class="text-center mb-4">Support Requests</h2>

        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Request ID</th>
                        <th scope="col">Customer ID</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($supportRequests->isEmpty())
                        <tr>
                            <td colspan="6">No support requests.</td>
                        </tr>
                    @else
                        @foreach($supportRequests as $request)
                            <tr>
                                <td>{{ $request->id }}</td>
                                <td>{{ $request->user_id }}</td>
                                <td>{{ $request->user->FirstName ?? 'Unknown' }} {{ $request->user->LastName ?? 'Unknown' }}</td>
                                <td>{{ $request->subject }}</td>

                                <td>
                                    <span class="badge
                                    @if($request->status === 'open') text-bg-primary
                                    @elseif($request->status === 'in_progress') text-bg-warning
                                    @elseif($request->status === 'closed') text-bg-success
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <button class="btn btn-primary btn-sm" onclick="showEditForm({{ json_encode($request) }})">
                                        <span class="glyphicon glyphicon-search"></span> Check
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>



        <div id="editUserSection" class="form-section">
            <h4>Update Support Request</h4>
            <div class="card">
                <form method="POST" id="updateUserForm" action="{{ route('HelpCenter.update', '') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Request ID:</label>
                        <p id="requestID"></p>
                    </div>
                    <div class="mb-3">
                        <label>Customer ID:</label>
                        <p id="customerID"></p>
                    </div>
                    <div class="mb-3">
                        <label>Customer Name:</label>
                        <p id="customerName"></p>
                    </div>
                    <div class="mb-3">
                        <label>Subject:</label>
                        <p id="subject"></p>
                    </div>
                    <div class="mb-3">
                        <label>Issue:</label>
                        <p id="issue"></p>
                    </div>
                    <div class="mb-3">
                        <label>Solution:</label>
                        <p id="solution"></p>
                        <p id="nosolutionMessage" style="display: none;">No solution yet</p>
                    </div>
                    <div class="mb-3">
                        <label>Uploaded Photo:</label><br>
                        <img id="Image" src="" alt="Uploaded Image" style="width: 300px; height: auto; display: none;" />
                        <p id="noImageMessage" style="display: none;">No image uploaded.</p>
                    </div>

                    <div class="mb-3">
                        <label for="solution">Solution</label>
                        <textarea class="form-control" id="solution" name="solution" rows="3" placeholder="Enter solution"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status">Update Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="open">open</option>
                            <option value="in_progress">in_progress</option>
                            <option value="closed">closed</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-custom">Save Changes</button>
                    <button type="button" class="btn btn-secondary" onclick="hideForms()">Cancel</button>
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
        function hideForms() {
            document.getElementById('editUserSection').style.display = 'none';
        }

        function showEditForm(request) {
            document.getElementById('editUserSection').style.display = 'block';
            document.getElementById('requestID').innerText = request.id;
            document.getElementById('customerID').innerText = request.user_id;
            document.getElementById('customerName').innerText = request.user.FirstName + ' ' + request.user.LastName;
            document.getElementById('subject').innerText = request.subject;
            document.getElementById('issue').innerText = request.description;
            document.getElementById('solution').innerText = request.solution;
            document.getElementById('updateUserForm').action = "{{ route('HelpCenter.update', '') }}/" + request.id;

            if (request.photo) {
                document.getElementById('Image').src = "{{ asset('') }}" + request.photo;
                document.getElementById('Image').style.display = 'block';
                document.getElementById('noImageMessage').style.display = 'none';
            } else {
                document.getElementById('Image').style.display = 'none';
                document.getElementById('noImageMessage').style.display = 'block';
            }
            if (request.solution) {
                document.getElementById('nosolutionMessage').style.display = 'none';
            } else {
                document.getElementById('nosolutionMessage').style.display = 'block';
            }
          }
    </script>
@endsection
