@include('layouts.admin.header')

<div class="container mt-4">
    <h4>Create Employee</h4>
    <form method="POST" action="{{ route('admin.employees.store') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <div class="input-group">
                <input type="password" name="password" id="passwordField" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                    <i class="fa fa-eye" id="toggleIcon"></i>
                </button>
            </div>
        </div>

        <button class="btn btn-success">Create</button>
        <a href="{{ route('admin.employees') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@include('layouts.admin.footer')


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

