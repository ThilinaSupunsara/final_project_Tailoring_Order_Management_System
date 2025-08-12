@extends('layouts.dashboard')
@section('content')

<div class="container">
    <h2 class="text-center mb-4">Support FAQs</h2>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4></h4>
        <button class="btn btn-custom" onclick="showAddForm()">Add New FAQs</button>
    </div>

    <div class="table-container">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">FAQs ID</th>
                    <th scope="col">Question</th>
                    <th scope="col">Answer</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if($FAQs->isEmpty())
                    <tr>
                        <td colspan="6">No FAQs.</td>
                    </tr>
                @else
                    @foreach($FAQs as $faq)
                        <tr>
                            <td>{{ $faq->id }}</td>
                            <td>{{ $faq->question }}</td>
                            <td><textarea style="width: 50rem; border: none; background: none;" readonly>{{ $faq->answer }}</textarea></td>

                            <td>
                                <button class="btn btn-success btn-sm" onclick="showEditForm({{ json_encode($faq) }})"><span class="glyphicon glyphicon-cog"></span></button>
                                <a href="{{ route('ManageFAQs.destroy',$faq->id) }}" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete the FAQ?');">
                                    <span class="glyphicon glyphicon-trash"></span>
                                 </a>

                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>


    <div id="addUserSection" class="form-section">
        <h4>Add New FAQ</h4>
        <div class="card">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" id="addUserForm" action="{{ route('ManageFAQs.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="question" class="form-label">Question</label>
                    <input type="text" class="form-control" name="question" id="question" placeholder="Enter Question" required>
                </div>

                <div class="mb-3">
                    <label for="answer" class="form-label">Answer</label>
                    <textarea class="form-control" id="answer" rows="4" name="answer" placeholder="Enter Answer" required></textarea>
                </div>

                <button type="submit" class="btn btn-custom">Add FAQ</button>
                <button type="button" class="btn btn-secondary" onclick="hideForms()">Cancel</button>
            </form>
        </div>
    </div>

  
    <div id="editUserSection" class="form-section">
        <h4>Edit FAQ</h4>
        <div class="card">
            <form method="POST" id="updateUserForm" action="{{ route('ManageFAQs.update', '') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="editquestion" class="form-label">Question</label>
                    <input type="text" class="form-control" name="question" id="editquestion" placeholder="Enter Question" required>
                </div>

                <div class="mb-3">
                    <label for="editanswer" class="form-label">Answer</label>
                    <textarea class="form-control" id="editanswer" rows="4" name="answer" placeholder="Enter Answer" required></textarea>
                </div>

                <button type="submit" class="btn btn-custom">Save Changes</button>
                <button type="button" class="btn btn-secondary" onclick="hideForms()">Cancel</button>
            </form>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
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
        transition: all 0.3s ease;
    }
</style>

<script>
    function showAddForm() {
        document.getElementById('addUserSection').style.display = 'block';
        document.getElementById('editUserSection').style.display = 'none';
    }

    function showEditForm(faq) {
        document.getElementById('editUserSection').style.display = 'block';
        document.getElementById('addUserSection').style.display = 'none';

        document.getElementById('editquestion').value = faq.question;
        document.getElementById('editanswer').value = faq.answer;

        document.getElementById('updateUserForm').action = "{{ route('ManageFAQs.update', '') }}/" + faq.id;

    }

    function hideForms() {
        document.getElementById('addUserSection').style.display = 'none';
        document.getElementById('editUserSection').style.display = 'none';
    }
</script>

@endsection
