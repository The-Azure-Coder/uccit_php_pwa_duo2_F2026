<x-admin-layout>
    @php
        $form_data = [];
        foreach (['name', 'code', 'credits', 'prerequisites', 'description'] as $field) {
            $input = old($field, $course->{$field});
            $form_data[$field] = is_scalar($input) ? (string) $input : '';
        }
    @endphp

    <div class="dashboard-heading">
        <div>
            <h1>{{ $course->exists ? 'Edit course' : 'Add new course' }}</h1>
            <p>{{ $course->exists ? 'Update this department course record.' : 'Enter the details for a new department course.' }}</p>
        </div>
        <a href="{{ route('admin.courses.index') }}" class="btn-secondary">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to courses
        </a>
    </div>

    <section class="dashboard-panel course-form-panel">
        <div class="panel-heading">
            <h2>Course information</h2>
        </div>

        <form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
            method="POST" class="course-form">
            @csrf
            @if ($course->exists)
                @method('PUT')
            @endif

            <div class="course-form-grid">
                <div class="input-form-group">
                    <label for="name">Course name *</label>
                    <input type="text" name="name" id="name" value="{{ $form_data['name'] }}"
                        placeholder="Enter course name" maxlength="64" required
                        @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name') <p class="field-error" id="name-error">{{ $message }}</p> @enderror
                </div>

                <div class="input-form-group">
                    <label for="code">Course code *</label>
                    <input type="text" name="code" id="code" value="{{ $form_data['code'] }}"
                        placeholder="e.g. ITT307" pattern="[A-Z]{3}[0-9]{3}" maxlength="6"
                        title="Enter three uppercase letters followed by three digits" required
                        @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
                    @error('code') <p class="field-error" id="code-error">{{ $message }}</p> @enderror
                </div>

                <div class="input-form-group">
                    <label for="credits">Credits *</label>
                    <select name="credits" id="credits" required
                        @error('credits') aria-invalid="true" aria-describedby="credits-error" @enderror>
                        <option value="">Select credits</option>
                        @for ($credits = 1; $credits <= 4; $credits++)
                            <option value="{{ $credits }}" @selected($form_data['credits'] === (string) $credits)>{{ $credits }}</option>
                        @endfor
                    </select>
                    @error('credits') <p class="field-error" id="credits-error">{{ $message }}</p> @enderror
                </div>

                <div class="input-form-group">
                    <label for="prerequisites">Prerequisites</label>
                    <input type="text" name="prerequisites" id="prerequisites" value="{{ $form_data['prerequisites'] }}"
                        placeholder="e.g. ITT101" maxlength="6"
                        @error('prerequisites') aria-invalid="true" aria-describedby="prerequisites-error" @enderror>
                    @error('prerequisites') <p class="field-error" id="prerequisites-error">{{ $message }}</p> @enderror
                </div>

                <div class="input-form-group full-width">
                    <label for="description">Description *</label>
                    <textarea name="description" id="description" rows="5" maxlength="255"
                        placeholder="Enter course description..." required
                        @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ $form_data['description'] }}</textarea>
                    @error('description') <p class="field-error" id="description-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="course-form-actions">
                <button type="submit" class="dashboard-btn">{{ $course->exists ? 'Save changes' : 'Add course' }}</button>
                <a href="{{ route('admin.courses.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
</x-admin-layout>
