@include('layouts.employee.header')

<div class="container mt-4">
    <h4>Edit Client</h4>
    <form method="POST" action="{{ route('employee.client.update', $client->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $client->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $client->email }}" class="form-control" required>
        </div>
        <?php
        /*
        <div class="mb-3">
            <label>Old Password (hashed)</label>
            <input type="text" class="form-control" value="{{ $client->password }}" readonly>
        </div>
        */
        ?>
        <div class="mb-3">
            <label>New Password (leave blank to keep existing)</label>
            <div class="input-group">
                <input type="password" name="password" id="passwordField" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                    <i class="fa fa-eye" id="toggleIcon"></i>
                </button>
            </div>
        </div>
        
        @if(auth()->guard('employee')->user()->can('Edit Client'))
           <button class="btn btn-warning">Update</button>
        @endif
        <a href="{{ route('employee.client') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@include('layouts.employee.footer')

<script>
    function togglePassword() {
        const field = document.getElementById("passwordField");
        const icon = document.getElementById("toggleIcon");
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            field.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
