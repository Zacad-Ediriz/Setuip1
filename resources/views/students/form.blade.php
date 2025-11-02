
<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />
        <div class="max-w-3xl mx-auto bg-white shadow p-6 rounded">
    <form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
        @csrf
        @if($student->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label>School</label>
            <select name="school_id" required class="form-control">
                <option value="">Select School</option>
                @foreach($schools as $id => $name)
                    <option value="{{ $id }}" {{ old('school_id', $student->school_id) == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $student->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Date of Birth</label>
            <input type="date" name="date_of_birth" class="form-control"
                   value="{{ old('date_of_birth', $student->date_of_birth) }}" required>
        </div>

        <div class="mb-3">
            <label>Caste</label>
            <input type="text" name="caste" class="form-control"
                   value="{{ old('caste', $student->caste) }}">
        </div>

        <div class="mb-3">
            <label><input type="checkbox" name="disability_status" value="1" {{ old('disability_status', $student->disability_status) ? 'checked' : '' }}> Disability</label>
        </div>

        <div class="mb-3">
            <label>Image Path</label>
            <input type="text" name="image_path" class="form-control"
                   value="{{ old('image_path', $student->image_path) }}">
        </div>

        <div class="mb-3">
            <label>Fingerprint Data</label>
            <textarea name="fingerprint_data" class="form-control">{{ old('fingerprint_data', $student->fingerprint_data) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Payment Amount</label>
            <input type="number" step="0.01" name="payment_amount" class="form-control"
                   value="{{ old('payment_amount', $student->payment_amount) }}">
        </div>

        <div class="mb-3">
            <label>Payment Status</label>
            <select name="payment_status" class="form-control">
                <option value="unpaid" {{ old('payment_status', $student->payment_status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ old('payment_status', $student->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>

        <div class="mb-3">
            <label><input type="checkbox" name="graduated" value="1" {{ old('graduated', $student->graduated) ? 'checked' : '' }}> Graduated</label>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $student->exists ? 'Update' : 'Create' }} Student
        </button>
    </form>
</div>
       
    </main>
</x-app-layout>








