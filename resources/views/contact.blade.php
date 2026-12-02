<x-app-layout>
    <section class="course-page-heading">
        <div class="home-shell">
            <p class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> / Contact</p>
            <h1>Contact the HOD</h1>
            <p>Send your questions, academic enquiries, or feedback to the IT Department.</p>
        </div>
    </section>
    <section class="public-contact">
        <div class="formCon">
            <form method="POST" action="{{ route('contact.store') }}" novalidate>
                @csrf
                <h3>GET IN TOUCH</h3><h1>Send us a message</h1>
                <p class="disabledtext">Complete all fields below to send your enquiry.</p>
                @if (session('status')) <p class="flash-success" role="status">{{ session('status') }}</p> @endif
                <div class="input-fields">
                    <div class="row">
                        <div class="input-group">
                            <label for="name">Full name *</label>
                            <input type="text" id="name" name="name" value="{{ is_string(old('name')) ? old('name') : '' }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                            @error('name') <p class="field-error" id="name-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="input-group">
                            <label for="email">Email address *</label>
                            <input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email') <p class="field-error" id="email-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" value="{{ is_string(old('subject')) ? old('subject') : '' }}" @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                        @error('subject') <p class="field-error" id="subject-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="input-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" aria-describedby="message-hint{{ $errors->has('message') ? ' message-error' : '' }}" @error('message') aria-invalid="true" @enderror>{{ is_string(old('message')) ? old('message') : '' }}</textarea>
                        <p class="disabledtext" id="message-hint">10–1,000 characters</p>
                        @error('message') <p class="field-error" id="message-error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit">Send Message</button>
                </div>
            </form>
            <aside class="note">
                <h2>Department enquiries</h2>
                <p>Use this form for information about IT courses, admissions, or general academic guidance.</p>
            </aside>
        </div>
    </section>
</x-app-layout>
