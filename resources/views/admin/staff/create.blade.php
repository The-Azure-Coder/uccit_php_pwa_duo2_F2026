<x-admin-layout>
    <div class="dashboard-heading staff-page-heading">
        <div><h1>Add staff member</h1><p>Enter directory information and upload a photo.</p></div>
        <a href="{{ route('admin.staff.index') }}" class="staff-back-link">Back to staff</a>
    </div>
    <section class="staff-form-card">
        <div class="staff-form-card-header"><h2>Staff profile</h2><span>New record</span></div>
        <form class="staff-form-body" action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @foreach ([['name' => 'Full name', 'email' => 'Email address'], ['position' => 'Position', 'phone' => 'Phone number']] as $row)
                <div class="row">
                @foreach ($row as $field => $label)
                <div class="input-group">
                    <label for="{{ $field }}">{{ $label }} *</label>
                    <input type="{{ $field === 'email' ? 'email' : 'text' }}" id="{{ $field }}" name="{{ $field }}" value="{{ is_string(old($field)) ? old($field) : '' }}" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field) <p class="field-error" id="{{ $field }}-error">{{ $message }}</p> @enderror
                </div>
                @endforeach
                </div>
            @endforeach
            <div class="input-group staff-photo-field">
                <label for="photo">Image *</label>
                <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png" @error('photo') aria-invalid="true" aria-describedby="photo-error" @enderror>
                <p class="disabledtext">JPG or PNG, maximum 2 MB.</p>
                @error('photo') <p class="field-error" id="photo-error">{{ $message }}</p> @enderror
            </div>
            <div class="staff-form-actions"><button type="submit" class="dashboard-btn">Add staff member</button><a href="{{ route('admin.staff.index') }}" class="btn-secondary">Cancel</a></div>
        </form>
    </section>
</x-admin-layout>
