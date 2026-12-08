{{-- Form karyawan, dipakai di halaman create & edit. $employee = null saat create --}}
@php
    $employee ??= null;
    $input = 'w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500';
    // Ambil nilai lama (setelah gagal validasi) atau data karyawan
    $val = fn ($field) => old($field, $employee?->{$field} instanceof \DateTimeInterface
        ? $employee->{$field}->format('Y-m-d')
        : $employee?->{$field});
@endphp

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
        <h3 class="font-semibold text-red-700 mb-2">Please correct the following errors:</h3>
        <ul class="list-disc pl-5 text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>
        <label class="block text-sm font-medium mb-2">Employee Code *</label>
        <input type="text" name="employee_code" required maxlength="20" value="{{ $val('employee_code') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Full Name *</label>
        <input type="text" name="fullname" required maxlength="200" value="{{ $val('fullname') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Email *</label>
        <input type="email" name="email" required maxlength="150" value="{{ $val('email') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Phone</label>
        <input type="text" name="phone" maxlength="20" value="{{ $val('phone') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Gender</label>
        <select name="gender_id" class="{{ $input }}">
            <option value="">Select Gender</option>
            @foreach ($genders as $gender)
                <option value="{{ $gender->id }}" @selected($val('gender_id') == $gender->id)>{{ $gender->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ $val('date_of_birth') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Hire Date *</label>
        <input type="date" name="hire_date" required value="{{ $val('hire_date') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Division</label>
        <select name="division_id" id="division_id" class="{{ $input }}">
            <option value="">Select Division</option>
            @foreach ($divisions as $division)
                <option value="{{ $division->id }}" @selected($val('division_id') == $division->id)>{{ $division->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Department</label>
        {{-- Opsi difilter sesuai divisi yang dipilih (lihat script di bawah) --}}
        <select name="department_id" id="department_id" class="{{ $input }}">
            <option value="">Select Department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" data-division="{{ $department->division_id }}"
                        @selected($val('department_id') == $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Position</label>
        <select name="position_id" class="{{ $input }}">
            <option value="">Select Position</option>
            @foreach ($positions as $position)
                <option value="{{ $position->id }}" @selected($val('position_id') == $position->id)>{{ $position->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Grade</label>
        <select name="grade_id" class="{{ $input }}">
            <option value="">Select Grade</option>
            @foreach ($grades as $grade)
                <option value="{{ $grade->id }}" @selected($val('grade_id') == $grade->id)>{{ $grade->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Regional *</label>
        <select name="regional_id" required class="{{ $input }}">
            <option value="">Select Regional</option>
            @foreach ($regionals as $regional)
                <option value="{{ $regional->id }}" @selected($val('regional_id') == $regional->id)>{{ $regional->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Bank Account *</label>
        <input type="text" name="bank_account" required maxlength="30" pattern="[0-9]+" inputmode="numeric"
               title="Numbers only" value="{{ $val('bank_account') }}" class="{{ $input }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Employment Status</label>
        <select name="employment_status" class="{{ $input }}">
            <option value="active" @selected($val('employment_status') !== 'inactive')>Active</option>
            <option value="inactive" @selected($val('employment_status') === 'inactive')>Inactive</option>
        </select>
    </div>

</div>

<div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-200">
    <a href="{{ route('employees.index') }}" class="px-5 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50">Cancel</a>
    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Save Employee</button>
</div>

@push('scripts')
<script>
    // Tampilkan department yang sesuai divisi terpilih saja
    (function () {
        const division = document.getElementById('division_id');
        const department = document.getElementById('department_id');

        function filterDepartments() {
            Array.from(department.options).forEach(option => {
                if (!option.value) return;
                const match = !division.value || option.dataset.division === division.value;
                option.hidden = !match;
                if (!match && option.selected) department.value = '';
            });
        }

        division.addEventListener('change', filterDepartments);
        filterDepartments();
    })();
</script>
@endpush
